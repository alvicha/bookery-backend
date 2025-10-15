<?php

namespace App\Controller;

use App\Entity\Usuarios;
use App\Repository\UsuariosRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsuariosController extends AbstractController
{
    #[Route('/usuarios', name: 'app_usuarios')]
    public function index(): Response
    {
        return $this->render('usuarios/index.html.twig', [
            'controller_name' => 'UsuariosController',
        ]);
    }

    #[Route('api/createUser', name: 'app_usuarios_new', methods: ['POST'])]
    public function createUser(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (
                !isset(
                $data['nombre'],
                $data['apellidos'],
                $data['email'],
                $data['fecha_nacimiento'],
                $data['password'],
                $data['telefono'],
                $data['rol']
            )
            ) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $user = new Usuarios();
            $user->setNombre($data['nombre']);
            $user->setApellidos($data['apellidos']);
            $user->setEmail($data['email']);
            $user->setTelefono($data['telefono']);
            $user->setRol($data['rol']);
            $user->setFechaNacimiento(new \DateTime($data['fecha_nacimiento']));

            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            $user->setPassword($hashedPassword);

            $entityManager->persist($user);
            $entityManager->flush();

            return new JsonResponse([
                'status' => 'Usuario creado y registrado con éxito',
            ], 201);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/users', name: 'app_usuarios_index')]
    public function listUsers(UsuariosRepository $usersRepository): JsonResponse
    {
        try {
            $users = $usersRepository->findAll();
            $data = [];

            foreach ($users as $user) {
                $data[] = [
                    'id' => $user->getId(),
                    'nombre' => $user->getNombre(),
                    'apellidos' => $user->getApellidos(),
                    'email' => $user->getEmail(),
                    'fecha_nacimiento' => $user->getFechaNacimiento(),
                    'password' => $user->getPassword(),
                    'telefono' => $user->getTelefono(),
                    'rol' => $user->getRol()
                ];
            }
            return new JsonResponse(['users' => $data], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    #[Route('/api/signIn', name: 'app_usuarios_index', methods: ['POST'])]
    public function signInUser(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['email'], $data['password'])) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';

            $user = $entityManager->getRepository(Usuarios::class)->findOneBy(['email' => $email]);

            if (!$user) {
                return new JsonResponse(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
            }

            $hashPasswordFromDb = $user->getPassword(); // Hash guardado en la base de datos

            if (!password_verify($password, $hashPasswordFromDb)) {
                return new JsonResponse(['error' => 'Contraseña incorrecta'], Response::HTTP_UNAUTHORIZED);
            }

            return new JsonResponse(['success' => 'Datos correctos'], Response::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener los datos del contexto',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    #[Route('api/getUsersEmail', name: 'list_users_email', methods: ['GET'])]
    public function getUsersByEmail(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $email = $request->query->get('email');
            dump($email);

            if (!$email) {
                return new JsonResponse(['error' => 'Email requerido'], Response::HTTP_BAD_REQUEST);
            }

            $user = $entityManager->getRepository(Usuarios::class)->findOneBy(['email' => $email]);

            $userData = [
                'id' => $user->getId(),
                'nombre' => $user->getNombre(),
                'apellidos' => $user->getApellidos(),
                'email' => $user->getEmail(),
                'fecha_nacimiento' => $user->getFechaNacimiento(),
                'password' => $user->getPassword(),
                'telefono' => $user->getTelefono(),
                'rol' => $user->getRol()
            ];

            return new JsonResponse($userData, JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener el usuario',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    #[Route('api/updateUsers/{id}', name: 'app_users_edit', methods: ['PATCH'])]
    public function updateUsersDB(Request $request, Usuarios $user, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (
                !isset(
                $data['nombre'],
                $data['apellidos'],
                $data['email'],
                $data['fecha_nacimiento'],
                $data['telefono']
            )
            ) {
                return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
            }

            $user->setNombre($data['nombre']);
            $user->setApellidos($data['apellidos']);
            $user->setEmail($data['email']);
            $user->setTelefono($data['telefono']);
            $user->setFechaNacimiento(new \DateTime($data['fecha_nacimiento']));
            $entityManager->persist($user);
            $entityManager->flush();

            return new JsonResponse(['status' => 'Usuario actualizado con éxito'], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al actualizar la plantilla',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
