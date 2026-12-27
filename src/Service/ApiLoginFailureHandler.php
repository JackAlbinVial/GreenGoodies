<?php
namespace App\Service;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccountStatusException;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

/**
 * Réponse renvoyée en cas d'échec de connexion à l'API (POST /api/login).
 *
 * Remplace le gestionnaire par défaut de LexikJWT, qui renvoie toujours une 401,
 * afin de respecter les spécifications techniques de l'API :
 * - identifiants incorrects   -> 401 Unauthorized
 * - accès API non activé      -> 403 Forbidden
 *
 * Déclaré dans security.yaml (pare-feu "api_login", option failure_handler).
 */
class ApiLoginFailureHandler implements AuthenticationFailureHandlerInterface
{
    /**
     * Construit la réponse JSON selon la raison de l'échec.
     */
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        // Exception levée par ApiUserChecker : compte valide mais accès API non activé
        if ($exception instanceof AccountStatusException) {
            return new JsonResponse([
                'code'    => Response::HTTP_FORBIDDEN,
                'message' => $exception->getMessageKey(),
            ], Response::HTTP_FORBIDDEN);
        }

        // Tout autre échec : email inconnu ou mot de passe incorrect
        return new JsonResponse([
            'code'    => Response::HTTP_UNAUTHORIZED,
            'message' => 'Identifiants incorrects.',
        ], Response::HTTP_UNAUTHORIZED);
    }
}
