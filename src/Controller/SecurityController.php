<?php
namespace App\Controller;

use App\Form\LoginFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Connexion et déconnexion des utilisateurs du site.
 *
 * L'authentification elle-même est réalisée par le composant Security
 * (pare-feu "main", authentificateur form_login dans security.yaml).
 */
class SecurityController extends AbstractController
{
    /**
     * Affiche le formulaire de connexion.
     *
     * La soumission du formulaire est interceptée par le pare-feu, qui vérifie
     * les identifiants et le jeton CSRF : cette méthode ne fait qu'afficher la page,
     * avec l'éventuelle erreur de la dernière tentative.
     */
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Un utilisateur déjà connecté est renvoyé vers l'accueil
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        // Pré-remplit l'email saisi lors de la dernière tentative
        $form = $this->createForm(LoginFormType::class, [
            '_username' => $authenticationUtils->getLastUsername(),
        ]);

        return $this->render('security/login.html.twig', [
            'loginForm' => $form,
            // Erreur de la dernière tentative (null s'il n'y en a pas)
            'error'     => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    /**
     * Déconnexion : la route doit exister, mais elle est interceptée par le pare-feu
     * (option logout de security.yaml), qui déconnecte l'utilisateur et le redirige.
     */
    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        // Jamais exécuté : la déconnexion est gérée par le pare-feu (security.yaml)
        throw new \LogicException('Cette méthode est interceptée par le pare-feu.');
    }
}
