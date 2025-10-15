<?php

namespace App\Controller;

use App\Entity\Libro;
use App\Entity\Reserva;
use App\Entity\Usuarios;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservasController extends AbstractController
{
    #[Route('/reservas', name: 'app_reservas')]
    public function index(): Response
    {
        return $this->render('reservas/index.html.twig', [
            'controller_name' => 'ReservasController',
        ]);
    }

    #[Route('/api/showBookingsByUser/{id}', name: 'app_bookings_all', methods: ['GET'])]
    public function listBookingsByUser(Usuarios $user, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $bookings = $entityManager->getRepository(Reserva::class)->findBy([
            'usuario' => $user,
            'estado' => 'confirmada',
        ]);

            $data = [];
            foreach ($bookings as $booking) {
                $data[] = [
                    'id' => $booking->getId(),
                    'fecha' => $booking->getFechaReserva()?->format('Y-m-d'),
                    'hora' => $booking->getHora(),
                    'estado' => $booking->getEstado(),
                    'usuario' => $booking->getUsuario()->getNombre(),
                ];
            }
            return new JsonResponse(['bookings' => $data], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('api/getPendingBooks/{id}', name: 'app_user_bookings', methods: ['GET'])]
    public function getPendingBooks(Usuarios $user, EntityManagerInterface $entityManager): JsonResponse
    {
        if (!$user) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        $booking = $entityManager->getRepository(Reserva::class)->findOneBy([
            'usuario' => $user,
            'estado' => 'pendiente',
        ]);

        if (!$booking) {
            return new JsonResponse(['books' => []], 200);
        }

        $books = [];
        foreach ($booking->getLibros() as $book) {
            $books[] = [
                'id' => $book->getId(),
                'titulo' => $book->getTitulo(),
                'autor' => $book->getAutor(),
                'imagen' => $book->getImagen(),
                'precio' => $book->getPrecio()
            ];
        }

        return new JsonResponse(['books' => $books], JsonResponse::HTTP_OK);
    }

    #[Route('api/createBooking', name: 'app_booking_new', methods: ['POST'])]
    public function createBooking(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['userId'], $data['bookId'])) {
                return new JsonResponse(['error' => 'Id del usuario e id del libro son obligatorios'], 400);
            }

            $idUser = $data['userId'];
            $idBook = $data['bookId'];

            $user = $entityManager->getRepository(Usuarios::class)->find($idUser);
            $book = $entityManager->getRepository(Libro::class)->find($idBook);

            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $booking = $entityManager->getRepository(Reserva::class)->findOneBy([
                'usuario' => $user,
                'estado' => 'pendiente',
            ]);

            if (!$booking) {
                $booking = new Reserva();
                $booking->setUsuario($user);
                $booking->setEstado('pendiente');
                $booking->setFechaReserva(new \DateTime());
                $booking->setHora("14:00");
            }

            if ($booking->addBookToBooking($book)) {
                return new JsonResponse(['error' => 'Este libro ya está añadido a la cesta'], 409);
            }

            $entityManager->persist($booking);
            $entityManager->flush();
            return new JsonResponse(['success' => 'Reserva del libro creada en estado pendiente'], Response::HTTP_OK);

        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('api/updateBooking/{id}', name: 'app_bookings_edit', methods: ['PATCH'])]
    public function updateBookingDB(Request $request, Usuarios $user, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['fechaReserva'], $data['horaReserva'], $data['estado'])) {
                return new JsonResponse([
                    'error' => 'Faltan datos obligatorios: fecha de reserva, hora de reserva o estado.'
                ], 400);
            }

            $booking = $entityManager->getRepository(Reserva::class)->findOneBy([
                'usuario' => $user,
                'estado' => 'pendiente',
            ]);

            $booking->setFechaReserva(new \DateTime($data['fechaReserva']));
            $booking->setHora($data['horaReserva']);
            $booking->setEstado($data['estado']);

            $entityManager->flush();
            return new JsonResponse(['status' => 'Reserva actualizada y realizada con éxito'], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al actualizar y realizar la reserva',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/deleteBookFromCart/{user}/{book}', methods: ['DELETE'], name: 'bookings_book_delete')]
    public function deleteBookByCart(Usuarios $user, Libro $book, EntityManagerInterface $em): JsonResponse
    {
        try {
            if (!$user || !$book) {
                return new JsonResponse(['error' => 'Usuario o libro no encontrado'], 404);
            }

            $booking = $em->getRepository(Reserva::class)->findOneBy([
                'usuario' => $user,
                'estado' => 'pendiente',
            ]);

            if ($booking) {
                $booking->removeBookBooking($book);
                $em->flush();
                return new JsonResponse(['success' => 'Libro eliminado de la cesta'], JsonResponse::HTTP_OK);
            } else {
                return new JsonResponse(['error' => 'No hay reserva pendiente para este usuario'], 404);
            }

        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al eliminar el libro de la reserva',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
