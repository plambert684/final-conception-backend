<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Exception\ValidationFailedException;

#[AsEventListener(event: KernelEvents::EXCEPTION)]
final class ApiExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/api')) {
            return;
        }

        $exception = $event->getThrowable();
        $status = $exception instanceof HttpExceptionInterface ? $exception->getStatusCode() : 500;

        $contenu = ['erreur' => match ($status) {
            400 => 'Requête invalide.',
            403 => 'Accès refusé : droits insuffisants.',
            404 => 'Ressource introuvable.',
            405 => 'Méthode HTTP non autorisée.',
            415 => 'Le corps de la requête doit être en JSON.',
            422 => 'Données invalides.',
            default => 'Erreur interne du serveur.',
        }];

        $validation = $exception->getPrevious();
        if ($validation instanceof ValidationFailedException) {
            $contenu['erreur'] = 'Données invalides.';
            foreach ($validation->getViolations() as $violation) {
                $contenu['details'][$violation->getPropertyPath()][] = $violation->getMessage();
            }
        }

        $event->setResponse(new JsonResponse($contenu, $status));
    }
}
