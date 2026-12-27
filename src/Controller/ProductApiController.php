<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * API : catalogue des produits au format JSON.
 *
 * L'accès est protégé par le pare-feu "api" (security.yaml) :
 * - un token JWT valide est obligatoire (en-tête Authorization: Bearer <token>) ;
 * - l'utilisateur doit avoir activé son accès API (vérifié par ApiUserChecker).
 */
class ProductApiController extends AbstractController
{
    /**
     * Renvoie la liste de tous les produits.
     *
     * Le Serializer n'expose que les champs du groupe "product:read",
     * avec les noms imposés par les spécifications techniques de l'API
     * (id, name, shortDescription, fullDescription, price, picture).
     */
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
