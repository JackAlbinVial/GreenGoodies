<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\AddToCartType;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/produit/{id}', name: 'app_product', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(int $id, Request $request, ProductRepository $productRepository, CartService $cartService): Response
    {
        $product = $productRepository->find($id);

        if (! $product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        /** @var User|null $user */
        $user = $this->getUser();

        // Visiteur non connecté : pas de formulaire, seulement le bouton vers la connexion
        if (! $user) {
            return $this->render('pages/productPage.html.twig', ['product' => $product]);
        }

        $currentQuantity = $cartService->getQuantity($user, $product);

        // Pré-rempli avec la quantité du panier, ou 1 si le produit n'y est pas encore
        $form = $this->createForm(AddToCartType::class, ['quantity' => $currentQuantity ?: 1]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $quantity = $form->get('quantity')->getData();
            $cartService->setQuantity($user, $product, $quantity);

            $this->addFlash('success', $quantity === 0
                    ? 'Le produit a été retiré de votre panier.'
                    : 'Votre panier a été mis à jour.');

            return $this->redirectToRoute('app_cart');
        }

        return $this->render('pages/productPage.html.twig', [
            'product'  => $product,
            'cartForm' => $form,
            'inCart'   => $currentQuantity > 0,
        ]);
    }
}
