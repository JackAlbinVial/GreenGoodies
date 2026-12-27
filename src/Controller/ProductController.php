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

/**
 * Page de détail d'un produit, avec le formulaire d'ajout au panier.
 */
class ProductController extends AbstractController
{
    /**
     * Affiche un produit et traite le formulaire d'ajout au panier.
     *
     * - Visiteur non connecté : seul un bouton vers la page de connexion est affiché.
     * - Utilisateur connecté : formulaire de quantité, pré-rempli si le produit est déjà dans le panier.
     *   Une quantité de 0 retire le produit du panier.
     *
     * La route accepte GET (affichage) et POST (envoi du formulaire à la même adresse).
     */
    #[Route('/produit/{id}', name: 'app_product', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(int $id, Request $request, ProductRepository $productRepository, CartService $cartService): Response
    {
        $product = $productRepository->find($id);

        // Produit inexistant : erreur 404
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

        // Les contraintes du formulaire (Validators) vérifient la quantité saisie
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
            // Détermine le libellé du bouton : « Mettre à jour » ou « Ajouter au panier »
            'inCart'   => $currentQuantity > 0,
        ]);
    }
}
