<?php

namespace App\Controller;

use App\Entity\Categorias;
use App\Entity\Libro;
use App\Entity\Reserva;
use App\Repository\LibroRepository;
use Doctrine\ORM\EntityManagerInterface;
use Proxies\__CG__\App\Entity\Usuarios;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LibrosController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/api/libros', name: 'app_api_libros')]
    public function index(): Response
    {
        return $this->render('api_libros/index.html.twig', [
            'controller_name' => 'LibrosController',
        ]);
    }

    #[Route('/api/showBooks', name: 'app_api_libros')]
    public function showBooks(LibroRepository $bookRepository): JsonResponse
    {
        try {
            $books = $bookRepository->findAll();
            $data = [];

            foreach ($books as $book) {
                $data[] = [
                    'id' => $book->getId(),
                    'titulo' => $book->getTitulo(),
                    'autor' => $book->getAutor(),
                    'imagen' => $book->getImagen(),
                    'precio' => $book->getPrecio(),
                ];
            }
            return new JsonResponse(['results' => $data], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('api/listBookByCategory/{id}', name: 'list_books_id', methods: ['GET'])]
    public function listBook(int $id): JsonResponse
    {
        try {
            $books = $this->showBooksByCategory($id);
            return new JsonResponse(['dataBooks' => $books], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al generar los libros de la categoría especificada',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showBooksByCategory(int $idCategory): array
    {
        $category = $this->entityManager->getRepository(Categorias::class)->find($idCategory);
        if (!$category) {
            throw new \Exception("La categoria con id $idCategory no existe.");
        }

        $books = [];
        foreach ($category->getLibros() as $bookCategory) {
            $books[] = [
                'id' => $bookCategory->getId(),
                'titulo' => $bookCategory->getTitulo(),
                'autor' => $bookCategory->getAutor(),
                'imagen' => $bookCategory->getImagen()
            ];
        }
        return $books;
    }


    #[Route('api/showBook/{id}', name: 'app_books_show', methods: ['GET'])]
    public function showBookById(Libro $book): JsonResponse
    {
        try {
            if (!$book) {
                return new JsonResponse(['error' => 'Libro no encontrado'], 404);
            }

            $data = [
                'id' => $book->getId(),
                'titulo' => $book->getTitulo(),
                'autor' => $book->getAutor(),
                'editorial' => $book->getEditorial(),
                'anyo_publicacion' => $book->getAnyoPublicacion(),
                'descripcion' => $book->getDescripcion(),
                'imagen' => $book->getImagen(),
                'isbn' => $book->getIsbn(),
                'num_paginas' => $book->getNumPaginas(),
                'idioma' => $book->getIdioma(),
                'precio' => $book->getPrecio(),
            ];

            return new JsonResponse($data, JsonResponse::HTTP_OK);

        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Error inesperado',
                'detalle' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/filterInfoBooks', name: 'filter_books', methods: ['POST'])]
    public function findBooksByFilters(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $filter = $data['search'] ?? '';

            $result = $this->findInfoBookByFilters($filter);

            return new JsonResponse([
                'books' => $result['data'],
                'total' => $result['total']
            ], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al procesar las plantillas con los filtros',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function findInfoBookByFilters(string $filter): array
    {
        $repo = $this->entityManager->getRepository(Libro::class);

        $qb = $repo->createQueryBuilder('b')
            ->innerJoin('b.categoria', 'c');
        $qb->addSelect('c');

        $qb->andWhere('b.titulo LIKE :search OR b.autor LIKE :search')
            ->setParameter('search', $filter . '%');

        $qbCount = clone $qb;
        $totalRecords = (int) $qbCount
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $templates = $qb->getQuery()->getResult();

        $formattedBooks = array_map(function ($book) {
            return [
                'id' => $book->getId(),
                'titulo' => $book->getTitulo(),
                'autor' => $book->getAutor(),
                'imagen' => $book->getImagen(),
            ];
        }, $templates);

        return [
            'data' => $formattedBooks,
            'total' => $totalRecords
        ];
    }

    #[Route('api/getBooksUser/{userId}', name: 'app_get_books', methods: ['GET'])]
    public function getBooksByUser(int $userId, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(Usuarios::class)->find($userId);

        if (!$user) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        $bookings = $entityManager->getRepository(Reserva::class)->findBy([
            'usuario' => $user,
            'estado' => 'confirmada',
        ]);

        if (!$bookings) {
            return new JsonResponse(['books' => []], 200);
        }

        $books = [];

        foreach ($bookings as $booking) {
            foreach ($booking->getLibros() as $book) {
                $books[] = [
                    'id' => $book->getId(),
                    'titulo' => $book->getTitulo(),
                    'autor' => $book->getAutor(),
                    'imagen' => $book->getImagen(),
                    'anyo_publicacion' => $book->getAnyoPublicacion(),
                    'idioma' => $book->getIdioma()
                ];
            }
        }

        return new JsonResponse(['books' => $books], JsonResponse::HTTP_OK);
    }
}
