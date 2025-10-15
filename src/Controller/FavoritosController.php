<?php

namespace App\Controller;

use App\Entity\Favoritos;
use Doctrine\ORM\EntityManagerInterface;
use Proxies\__CG__\App\Entity\Libro;
use Proxies\__CG__\App\Entity\Usuarios;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'app_favoritos')]
    public function index(): Response
    {
        return $this->render('favoritos/index.html.twig', [
            'controller_name' => 'FavoritosController',
        ]);
    }

    #[Route('api/like/getFavourites/{id}', name: 'app_favourites_user', methods: ['GET'])]
    public function getFavouritesBook(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(className: Usuarios::class)->find($id);

        if (!$user) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        $listFavourites = [];
        foreach ($user->getFavoritos() as $favourite) {
            $book = $favourite->getLibro();
            $listFavourites[] = [
                'id' => $book->getId(),
                'titulo' => $book->getTitulo(),
                'autor' => $book->getAutor(),
                'imagen' => $book->getImagen(),
                'idioma' => $book->getIdioma(),
            ];
        }

        return new JsonResponse(['favourites' => $listFavourites], JsonResponse::HTTP_OK);
    }


    #[Route('api/like/deleteLike/{idUser}/{idBook}', name: 'app_favorite_delete', methods: ['DELETE'])]
    public function deleteLikeBook(int $idUser, int $idBook, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $user = $entityManager->getRepository(className: Usuarios::class)->find($idUser);
            $book = $entityManager->getRepository(className: Libro::class)->find($idBook);

            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $favorite = $entityManager->getRepository(Favoritos::class)->findOneBy([
                'usuario' => $user,
                'libro' => $book
            ]);

            if ($favorite) {
                $entityManager->remove($favorite);
                $entityManager->flush();
                return new JsonResponse(['success', "Libro eliminado de favoritos"], Response::HTTP_OK);
            } else {
                return new JsonResponse(['error' => 'No hay reserva pendiente para este usuario'], 404);
            }

        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al eliminar el favorito',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    #[Route('api/like/createLike', name: 'app_favourite_new', methods: ['POST'])]
    public function addLikeBook(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['idUser'], $data['idBook'], $data['dateFavorite'])) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $idUser = $data['idUser'];
            $idBook = $data['idBook'];

            $user = $entityManager->getRepository(Usuarios::class)->find($idUser);
            $book = $entityManager->getRepository(Libro::class)->find($idBook);

            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $favourite = new Favoritos();
            $favourite->setFechaFavorito(new \DateTime($data['dateFavorite']));
            $favourite->setLibro($book);
            $user->addBookFavorito($favourite);

            $entityManager->persist($favourite);
            $entityManager->flush();
            return new JsonResponse(['success' => 'Libro añadido a favoritos'], Response::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al crear la valoración',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
