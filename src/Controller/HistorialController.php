<?php

namespace App\Controller;

use App\Entity\Historial;
use App\Entity\Libro;
use Doctrine\ORM\EntityManagerInterface;
use Proxies\__CG__\App\Entity\Usuarios;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HistorialController extends AbstractController
{
    #[Route('/historial', name: 'app_historial')]
    public function index(): Response
    {
        return $this->render('historial/index.html.twig', [
            'controller_name' => 'HistorialController',
        ]);
    }


    #[Route('api/createRecord', name: 'app_record_new', methods: ['POST'])]
    public function createRecord(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['idUser'], $data['idBook'], $data['dateRecord'])) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $idUser = $data['idUser'];
            $idBook = $data['idBook'];

            $user = $entityManager->getRepository(Usuarios::class)->find($idUser);
            $book = $entityManager->getRepository(Libro::class)->find($idBook);

            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $record = new Historial();
            $record->setFechaHistorial(new \DateTime($data['dateRecord']));
            $record->setLibro($book);
            $user->addBookHistorial($record);

            $entityManager->persist($record);
            $entityManager->flush();
            return new JsonResponse(['success' => 'Libro guardado en el historial'], Response::HTTP_OK);

        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al crear la valoración',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('api/getRecordByUser/{id}', name: 'app_record_user', methods: ['GET'])]
    public function getRecordByUser(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(Usuarios::class)->find($id);

        if (!$user) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        $records = [];
        foreach ($user->getHistorial() as $record) {
            $book = $record->getLibro();
            $records[] = [
                'id' => $book->getId(),
                'titulo' => $book->getTitulo(),
                'autor' => $book->getAutor(),
                'imagen' => $book->getImagen(),
                'fecha' => $record->getFechaHistorial()->format('Y-m-d'),
                'idioma' => $book->getIdioma(),
            ];
        }

        return new JsonResponse(['records' => $records], JsonResponse::HTTP_OK);
    }
}
