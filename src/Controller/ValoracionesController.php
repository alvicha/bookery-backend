<?php

namespace App\Controller;

use App\Entity\Libro;
use App\Entity\Valoraciones;
use App\Repository\ValoracionesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Proxies\__CG__\App\Entity\Usuarios;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ValoracionesController extends AbstractController
{
    #[Route('/valoraciones', name: 'app_valoraciones')]
    public function index(): Response
    {
        return $this->render('valoraciones/index.html.twig', [
            'controller_name' => 'ValoracionesController',
        ]);
    }

    #[Route('/api/showAllReviews', name: 'app_reviews_all', methods: ['GET'])]
    public function listReviews(ValoracionesRepository $reviewsRepository): JsonResponse
    {
        try {
            $reviews = $reviewsRepository->findAll();
            $data = [];

            foreach ($reviews as $review) {
                $data[] = [
                    'id' => $review->getId(),
                    'fecha' => $review->getFecha()->format('Y-m-d'),
                    'puntuacion' => $review->getPuntuacion(),
                    'comentarios' => $review->getComentarios(),
                    'usuario' => $review->getUsuario()->getId(),
                    'libro' => $review->getLibro()->getId(),
                ];
            }
            return new JsonResponse(['reviews' => $data], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener las opiniones',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    #[Route('api/getReviewsByBook/{id}', name: 'app_reviews_book', methods: ['GET'])]
    public function getReviewsByBook(Libro $book): JsonResponse
    {
        if (!$book) {
            return new JsonResponse(['error' => 'Libro no encontrado'], 404);
        }

        $reviews = [];
        foreach ($book->getValoraciones() as $book) {
            $reviews[] = [
                'id' => $book->getId(),
                'fecha' => $book->getFecha()->format('Y-m-d'),
                'puntuacion' => $book->getPuntuacion(),
                'comentarios' => $book->getComentarios(),
                'usuarioNombre' => $book->getUsuario()->getNombre(),
                'usuarioApellidos' => $book->getUsuario()->getApellidos(),
                'libro' => $book->getLibro()->getId(),
            ];
        }

        return new JsonResponse(['reviews' => $reviews], JsonResponse::HTTP_OK);
    }

    #[Route('api/createReview', name: 'app_reviews_new', methods: ['POST'])]
    public function createReview(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['date'], $data['rating'], $data['comment'], $data['idBook'], $data['idUser'])) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $idUser = $data['idUser'];
            $idBook = $data['idBook'];

            $user = $entityManager->getRepository(Usuarios::class)->find($idUser);
            $book = $entityManager->getRepository(Libro::class)->find($idBook);

            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $review = new Valoraciones();
            $review->setFecha(new \DateTime($data['date']));
            $review->setPuntuacion($data['rating']);
            $review->setComentarios($data['comment']);
            $review->setUsuario($user);
            $review->setLibro($book);

            $entityManager->persist($review);
            $entityManager->flush();
            return new JsonResponse(['success' => 'Valoración creada'], Response::HTTP_OK);

        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al crear la valoración',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
