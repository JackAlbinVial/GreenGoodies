<?php
namespace App\Controller\Api;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ProductApiController extends AbstractController
{
    #[Route('/api/products', name: 'api_products', methods: ['GET'])]
    public function list(ProductRepository $productRepository): JsonResponse
    {
        return $this->json(
            $productRepository->findAll(),
            JsonResponse::HTTP_OK,
            [],
            ['groups' => 'product:read']
        );
    }
}
