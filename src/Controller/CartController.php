<?php
namespace App\Controller;

use App\Entity\User;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Gestion du panier de l'utilisateur connecté : affichage, vidage et validation.
 *
 * La logique métier (calculs, création et validation de la commande) est déléguée
 * au CartService : le contrôleur ne fait que recevoir la requête et renvoyer la réponse.
 */
#[Route('/panier')]
#[IsGranted('ROLE_USER')] // toutes les routes du panier demandent d'être connecté
class CartController extends AbstractController
{
    public function __construct(private CartService $cartService)
    {
    }

    /**
     * Affiche le contenu du panier et son total.
     */
    #[Route('', name: 'app_cart', methods: ['GET'])]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $cart = $this->cartService->getCart($user);

        return $this->render('pages/cart.html.twig', [
            'cart'  => $cart,
            // Pas de panier en cours : total à zéro
            'total' => $cart ? $this->cartService->getTotal($cart) : '0.00',
        ]);
    }

    /**
     * Vide le panier (annule la commande en cours).
     */
    #[Route('/vider', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(Request $request): Response
    {
        // Protection contre les requêtes envoyées depuis un autre site (CSRF)
        if (! $this->isCsrfTokenValid('cart_clear', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();
        $this->cartService->clear($user);
        $this->addFlash('success', 'Votre panier a été vidé.');

        return $this->redirectToRoute('app_cart');
    }

    /**
     * Valide le panier : il devient une commande (date de validation et total enregistrés)
     * et apparaît ensuite dans l'historique de la page Mon compte.
     */
    #[Route('/valider', name: 'app_cart_validate', methods: ['POST'])]
    public function validate(Request $request): Response
    {
        // Protection contre les requêtes envoyées depuis un autre site (CSRF)
        if (! $this->isCsrfTokenValid('cart_validate', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user  = $this->getUser();
        $order = $this->cartService->validate($user);

        // $order vaut null si le panier était vide : rien à confirmer
        if ($order) {
            $this->addFlash('success', sprintf('Votre commande n°%d a bien été validée. Merci !', $order->getId()));
        }

        return $this->redirectToRoute('app_cart');
    }
}
