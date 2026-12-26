<?php
namespace App\Service;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccountStatusException;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

class ApiLoginFailureHandler implements AuthenticationFailureHandlerInterface
{
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        // Exception levée par ApiUserChecker : compte valide mais accès API non activé
        if ($exception instanceof AccountStatusException) {
            return new JsonResponse([
                'code'    => Response::HTTP_FORBIDDEN,
                'message' => $exception->getMessageKey(),
            ], Response::HTTP_FORBIDDEN);
        }

        return new JsonResponse([
            'code'    => Response::HTTP_UNAUTHORIZED,
            'message' => 'Identifiants incorrects.',
        ], Response::HTTP_UNAUTHORIZED);
    }
}
