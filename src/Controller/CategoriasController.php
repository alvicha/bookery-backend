<?php

namespace App\Controller;

use App\Repository\CategoriasRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoriasController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/categorias', name: 'app_categorias')]
    public function index(): Response
    {
        return $this->render('categorias/index.html.twig', [
            'controller_name' => 'CategoriasController',
        ]);
    }

    #[Route('/api/showCategories', name: 'app_categorias')]
    public function showCategories(CategoriasRepository $categoryRepository): JsonResponse
    {
        try {
            $categories = $categoryRepository->findAll();
            $data = [];

            foreach ($categories as $category) {
                $data[] = [
                    'id' => $category->getId(),
                    'nombre' => $category->getNombre(),
                ];
            }
            return new JsonResponse(['categories' => $data], JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'mensaje' => 'Error al obtener las categorías',
                'error' => $e->getMessage()
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }




}
