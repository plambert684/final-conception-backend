<?php

namespace App\Controller;

use App\Enum\StatutPilote;
use App\Repository\PiloteRepository;
use Doctrine\DBAL\Exception\ConnectionException;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class PiloteController extends AbstractController
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    #[Route('/api/pilotes/titulaires', methods: ['GET'], format: 'json')]
    public function titulaires(PiloteRepository $piloteRepository): JsonResponse
    {
        try {
            $pilotes = $piloteRepository->findBy(['statut' => StatutPilote::Titulaire], ['nom' => 'ASC']);

            return $this->json($pilotes, 200, [], [
                'groups' => 'pilote:read',
                DateTimeNormalizer::FORMAT_KEY => 'Y-m-d',
            ]);
        } catch (ConnectionException $e) {
            $this->logger->error($e->getMessage());

            return $this->json(['erreur' => 'Base de données indisponible.'], 503);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            return $this->json(['erreur' => 'Erreur interne du serveur.'], 500);
        }
    }
}
