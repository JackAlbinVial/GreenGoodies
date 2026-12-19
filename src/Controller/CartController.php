<?php
namespace App\Controller;

use App\Entity\User;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panier')]
#[IsGranted('ROLE_USER')] // toutes les routes du panier demandent d'être connecté
class CartController extends AbstractController
{
    public function __construct(private CartService $cartService)
    {
    }

    #[Route('', name: 'app_cart', methods: ['GET'])]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $cart = $this->cartService->getCart($user);

        return $this->render('pages/cart.html.twig', [
            'cart'  => $cart,
            'total' => $cart ? $this->cartService->getTotal($cart) : '0.00',
        ]);
    }

    #[Route('/vider', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(Request $request): Response
    {
        if (! $this->isCsrfTokenValid('cart_clear', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();
        $this->cartService->clear($user);
        $this->addFlash('success', 'Votre panier a été vidé.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/valider', name: 'app_cart_validate', methods: ['POST'])]
    public function validate(Request $request): Response
    {
        if (! $this->isCsrfTokenValid('cart_validate', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user  = $this->getUser();
        $order = $this->cartService->validate($user);

        if ($order) {
            $this->addFlash('success', sprintf('Votre commande n°%d a bien été validée. Merci !', $order->getId()));
        }

        return $this->redirectToRoute('app_cart');
    }
}
