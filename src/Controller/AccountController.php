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

#[Route('/mon-compte')]
#[IsGranted('ROLE_USER')]
class AccountController extends AbstractController
{
    #[Route('', name: 'app_account', methods: ['GET'])]
    public function index(OrderRepository $orderRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('pages/account.html.twig', [
            'orders' => $orderRepository->findValidatedByCustomer($user),
        ]);
    }

    #[Route('/api', name: 'app_account_api_toggle', methods: ['POST'])]
    public function toggleApiAccess(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (! $this->isCsrfTokenValid('api_toggle', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();
        $user->setApiAccess(! $user->isApiAccess());
        $entityManager->flush();

        $this->addFlash('success', $user->isApiAccess()
                ? 'Votre accès API est activé.'
                : 'Votre accès API est désactivé.');

        return $this->redirectToRoute('app_account');
    }

    #[Route('/supprimer', name: 'app_account_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager, Security $security): Response
    {
        if (! $this->isCsrfTokenValid('account_delete', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();

        // On déconnecte d'abord l'utilisateur, puis on supprime le compte.
        // Ses commandes et leurs lignes sont supprimées en cascade.
        $security->logout(false);

        $entityManager->remove($user);
        $entityManager->flush();

        $this->addFlash('success', 'Votre compte a bien été supprimé.');

        return $this->redirectToRoute('app_home');
    }
}
