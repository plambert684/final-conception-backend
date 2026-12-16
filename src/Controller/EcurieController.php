<?php

namespace App\Controller;

use App\Dto\PilotesEcurieInput;
use App\Repository\EcurieRepository;
use App\Repository\PiloteRepository;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class EcurieController extends AbstractController
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    #[Route('/api/ecuries/{id}/pilotes', requirements: ['id' => '\d+'], methods: ['PUT'], format: 'json')]
    public function modifierPilotes(
        int $id,
        #[MapRequestPayload] PilotesEcurieInput $input,
        EcurieRepository $ecurieRepository,
        PiloteRepository $piloteRepository,
        EntityManagerInterface $em,
    ): JsonResponse {
        try {
            $ecurie = $ecurieRepository->find($id);
            if (null === $ecurie) {
                return $this->json(['erreur' => 'Écurie introuvable.'], 404);
            }

            $pilotes = $piloteRepository->findBy(['id' => $input->pilotes]);

            if (count($pilotes) !== count(array_unique($input->pilotes))) {
                return $this->json(['erreur' => 'Pilote introuvable.'], 404);
            }

            foreach ($ecurie->getPilotes() as $pilote) {
                if (!in_array($pilote, $pilotes, true)) {
                    return $this->json(['erreur' => 'Un pilote ne peut pas être sans écurie.'], 422);
                }
            }

            foreach ($pilotes as $pilote) {
                $pilote->setEcurie($ecurie);
            }

            $em->flush();

            return $this->json($ecurie, 200, [], ['groups' => 'ecurie:read']);
        } catch (ConnectionException $e) {
            $this->logger->error($e->getMessage());

            return $this->json(['erreur' => 'Base de données indisponible.'], 503);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            return $this->json(['erreur' => 'Erreur interne du serveur.'], 500);
        }
    }
}
