<?php

namespace App\EventListener;

use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationFailureEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTExpiredEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTInvalidEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTNotFoundEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;

final class JwtErreurListener
{
    #[AsEventListener(event: Events::AUTHENTICATION_FAILURE)]
    public function identifiantsInvalides(AuthenticationFailureEvent $event): void
    {
        $event->setResponse(new JsonResponse(['erreur' => 'Identifiants invalides.'], 401));
    }

    #[AsEventListener(event: Events::JWT_NOT_FOUND)]
    public function tokenAbsent(JWTNotFoundEvent $event): void
    {
        $event->setResponse(new JsonResponse(['erreur' => 'Token JWT manquant.'], 401));
    }

    #[AsEventListener(event: Events::JWT_INVALID)]
    public function tokenInvalide(JWTInvalidEvent $event): void
    {
        $event->setResponse(new JsonResponse(['erreur' => 'Token JWT invalide.'], 401));
    }

    #[AsEventListener(event: Events::JWT_EXPIRED)]
    public function tokenExpire(JWTExpiredEvent $event): void
    {
        $event->setResponse(new JsonResponse(['erreur' => 'Token JWT expiré.'], 401));
    }
}
