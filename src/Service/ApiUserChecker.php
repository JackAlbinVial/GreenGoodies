<?php
namespace App\Service;

use App\Entity\User;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Vérifie que l'utilisateur a activé son accès API.
 *
 * Appliqué aux pare-feux "api_login" et "api" (security.yaml, option user_checker) :
 * - à la connexion : pas de token JWT délivré si l'accès est inactif ;
 * - à chaque requête : un token déjà obtenu est refusé dès que l'accès est désactivé.
 *
 * Le site web (pare-feu "main") n'est pas concerné.
 */
class ApiUserChecker implements UserCheckerInterface
{
    /**
     * Appelée avant la vérification du mot de passe : rien à contrôler ici.
     * Vérifier l'accès API à ce moment renverrait une 403 même avec un mauvais
     * mot de passe, et révélerait qu'un compte existe avec cet email.
     */
    public function checkPreAuth(UserInterface $user): void
    {
    }

    /**
     * Appelée une fois les identifiants validés : bloque l'utilisateur
     * si son accès API n'est pas activé dans la page Mon compte.
     *
     * @throws CustomUserMessageAccountStatusException transformée en 403 par ApiLoginFailureHandler
     */
    public function checkPostAuth(UserInterface $user): void
    {
        if (! $user instanceof User) {
            return;
        }

        if (! $user->isApiAccess()) {
            throw new CustomUserMessageAccountStatusException(
                "Accès API non activé. Activez-le depuis la page Mon compte."
            );
        }
    }
}
