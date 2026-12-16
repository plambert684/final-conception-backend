<?php

namespace App\Controller;

use App\Dto\InfractionFiltres;
use App\Dto\InfractionInput;
use App\Entity\Infraction;
use App\Repository\EcurieRepository;
use App\Repository\InfractionRepository;
use App\Repository\PiloteRepository;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class InfractionController extends AbstractController
{
    private const CONTEXTE = [
        'groups' => 'infraction:read',
        DateTimeNormalizer::FORMAT_KEY => 'Y-m-d',
    ];

    public function __construct(private LoggerInterface $logger)
    {
    }

    #[Route('/api/infractions', methods: ['GET'], format: 'json')]
    public function lister(
        InfractionRepository $infractionRepository,
        EcurieRepository $ecurieRepository,
        PiloteRepository $piloteRepository,
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)] InfractionFiltres $filtres = new InfractionFiltres(),
    ): JsonResponse {
        try {
            $ecurie = null;
            if (null !== $filtres->ecurie) {
                $ecurie = $ecurieRepository->find($filtres->ecurie);
                if (null === $ecurie) {
                    return $this->json(['erreur' => 'Écurie introuvable.'], 404);
                }
            }

            $pilote = null;
            if (null !== $filtres->pilote) {
                $pilote = $piloteRepository->find($filtres->pilote);
                if (null === $pilote) {
                    return $this->json(['erreur' => 'Pilote introuvable.'], 404);
                }
            }

            $date = null !== $filtres->date ? new \DateTime($filtres->date) : null;

            $infractions = $infractionRepository->findByFiltres($ecurie, $pilote, $date);

            return $this->json($infractions, 200, [], self::CONTEXTE);
        } catch (\DateMalformedStringException) {
            return $this->json(['erreur' => 'Date invalide, format attendu : AAAA-MM-JJ.'], 400);
        } catch (ConnectionException $e) {
            $this->logger->error($e->getMessage());

            return $this->json(['erreur' => 'Base de données indisponible.'], 503);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            return $this->json(['erreur' => 'Erreur interne du serveur.'], 500);
        }
    }

    #[Route('/api/infractions', methods: ['POST'], format: 'json')]
    #[IsGranted('ROLE_ADMIN')]
    public function infliger(
        #[MapRequestPayload] InfractionInput $input,
        EcurieRepository $ecurieRepository,
        PiloteRepository $piloteRepository,
        ValidatorInterface $validator,
        EntityManagerInterface $em,
    ): JsonResponse {
        try {
            $infraction = new Infraction();
            $infraction->setPoints($input->points);
            $infraction->setMontant($input->montant);
            $infraction->setCourse($input->course);
            $infraction->setDescription($input->description);
            $infraction->setDate(new \DateTime($input->date));

            if (null !== $input->pilote) {
                $pilote = $piloteRepository->find($input->pilote);
                if (null === $pilote) {
                    return $this->json(['erreur' => 'Pilote introuvable.'], 404);
                }
                $pilote->addInfraction($infraction);
            }

            if (null !== $input->ecurie) {
                $ecurie = $ecurieRepository->find($input->ecurie);
                if (null === $ecurie) {
                    return $this->json(['erreur' => 'Écurie introuvable.'], 404);
                }
                $infraction->setEcurie($ecurie);
            }

            $erreurs = $validator->validate($infraction);
            if (count($erreurs) > 0) {
                return $this->erreursValidation($erreurs);
            }

            $em->persist($infraction);
            $em->flush();

            return $this->json($infraction, 201, [], self::CONTEXTE);
        } catch (\DateMalformedStringException) {
            return $this->json(['erreur' => 'Date invalide, format attendu : AAAA-MM-JJ.'], 400);
        } catch (ConnectionException $e) {
            $this->logger->error($e->getMessage());

            return $this->json(['erreur' => 'Base de données indisponible.'], 503);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            return $this->json(['erreur' => 'Erreur interne du serveur.'], 500);
        }
    }

    private function erreursValidation(ConstraintViolationListInterface $erreurs): JsonResponse
    {
        $details = [];
        foreach ($erreurs as $erreur) {
            $details[$erreur->getPropertyPath() ?: 'infraction'][] = $erreur->getMessage();
        }

        return $this->json(['erreur' => 'Données invalides.', 'details' => $details], 422);
    }
}
