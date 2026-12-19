<?php
namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class ApiUserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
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

    public function checkPostAuth(UserInterface $user): void
    {
    }
}
