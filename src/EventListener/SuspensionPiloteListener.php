<?php

namespace App\EventListener;

use App\Entity\Infraction;
use App\Enum\StatutPilote;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;

#[AsEntityListener(event: Events::prePersist, method: 'prePersist', entity: Infraction::class)]
final class SuspensionPiloteListener
{
    public function prePersist(Infraction $infraction): void
    {
        $pilote = $infraction->getPilote();

        if (null === $pilote || null === $infraction->getPoints()) {
            return;
        }

        $pilote->setPointsPermis($pilote->getPointsPermis() - $infraction->getPoints());

        if ($pilote->getPointsPermis() < 1) {
            $pilote->setStatut(StatutPilote::Suspendu);
        }
    }
}
