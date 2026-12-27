<?php
namespace App\Controller;

use App\Entity\User;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Espace « Mon compte » de l'utilisateur connecté :
 * historique des commandes, activation de l'accès API et suppression du compte.
 *
 * Toutes les routes sont préfixées par /mon-compte et réservées aux utilisateurs connectés.
 */
#[Route('/mon-compte')]
#[IsGranted('ROLE_USER')]
class AccountController extends AbstractController
{
    /**
     * Affiche la page Mon compte avec la liste des commandes validées,
     * de la plus récente à la plus ancienne.
     */
    #[Route('', name: 'app_account', methods: ['GET'])]
    public function index(OrderRepository $orderRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('pages/account.html.twig', [
            'orders' => $orderRepository->findValidatedByCustomer($user),
        ]);
    }

    /**
     * Active ou désactive l'accès à l'API pour l'utilisateur connecté.
     * Sans accès activé, l'utilisateur ne peut pas obtenir de token JWT (voir ApiUserChecker).
     */
    #[Route('/api', name: 'app_account_api_toggle', methods: ['POST'])]
    public function toggleApiAccess(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Protection contre les requêtes envoyées depuis un autre site (CSRF)
        if (! $this->isCsrfTokenValid('api_toggle', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();

        // Inverse l'état actuel : activé -> désactivé, désactivé -> activé
        $user->setApiAccess(! $user->isApiAccess());
        $entityManager->flush();

        $this->addFlash('success', $user->isApiAccess()
                ? 'Votre accès API est activé.'
                : 'Votre accès API est désactivé.');

        return $this->redirectToRoute('app_account');
    }

    /**
     * Supprime le compte de l'utilisateur connecté ainsi que toutes ses commandes.
     */
    #[Route('/supprimer', name: 'app_account_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager, Security $security): Response
    {
        // Protection contre les requêtes envoyées depuis un autre site (CSRF)
        if (! $this->isCsrfTokenValid('account_delete', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();

        // On déconnecte d'abord l'utilisateur, puis on supprime le compte.
        // Ses commandes et leurs lignes sont supprimées en cascade
        // (orphanRemoval dans User et onDelete: CASCADE sur les relations).
        $security->logout(false);

        $entityManager->remove($user);
        $entityManager->flush();

        $this->addFlash('success', 'Votre compte a bien été supprimé.');

        return $this->redirectToRoute('app_home');
    }
}
