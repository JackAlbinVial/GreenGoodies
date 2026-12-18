<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{

    #[Route('/product/{id}', name: 'app_product')]
    public function showDetailProduct(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (! $product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        return $this->render('pages/productPage.html.twig', [
            'product' => $product,
        ]);
    }
}
