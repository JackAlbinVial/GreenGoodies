<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Inscription d'un nouvel utilisateur.
 */
class RegistrationController extends AbstractController
{
    /**
     * Affiche et traite le formulaire d'inscription.
     *
     * Les champs sont vérifiés par les contraintes de RegistrationFormType
     * (champs obligatoires, email valide, mots de passe identiques, CGU acceptées)
     * et l'unicité de l'email par la contrainte UniqueEntity de l'entité User.
     * Si tout est valide, l'utilisateur est enregistré, connecté automatiquement
     * et redirigé vers la page d'accueil.
     */
    #[Route('/inscription', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        Security $security,
        EntityManagerInterface $entityManager,
    ): Response {
        // Un utilisateur déjà connecté n'a pas besoin de s'inscrire
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Le mot de passe en clair n'est pas stocké : on enregistre uniquement sa version hashée
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);
            $entityManager->flush();

            // Connexion automatique puis redirection vers l'accueil (default_target_path)
            return $security->login($user, 'form_login', 'main') ?? $this->redirectToRoute('app_home');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
