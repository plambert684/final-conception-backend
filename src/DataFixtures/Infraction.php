<?php

namespace App\DataFixtures;

use App\Entity\Ecurie as EcurieEntity;
use App\Entity\Infraction as InfractionEntity;
use App\Entity\Pilote as PiloteEntity;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class Infraction extends Fixture implements DependentFixtureInterface
{
    public const PENALITES = [
        ['Verstappen', 3, 'Grand Prix de Monaco', 'Dépassement sous drapeau jaune', '2026-06-07'],
        ['Verstappen', 2, 'Grand Prix du Canada', 'Collision évitable', '2026-06-21'],
        ['Norris', 1, 'Grand Prix de Bahreïn', 'Limites de piste dépassées', '2026-04-12'],
        ['Tsunoda', 2, 'Grand Prix du Japon', 'Gêne en qualifications', '2026-03-29'],
        ['Colapinto', 4, 'Grand Prix d\'Italie', 'Sortie de stand dangereuse', '2026-09-06'],
    ];

    public const AMENDES = [
        ['Ferrari', 10000, 'Grand Prix de Grande-Bretagne', 'Remise en piste non sécurisée', '2026-07-05'],
        ['McLaren', 5000, 'Grand Prix d\'Espagne', 'Excès de vitesse dans la voie des stands', '2026-06-14'],
        ['Alpine', 15000, 'Grand Prix de Belgique', 'Infraction au règlement technique', '2026-07-26'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::PENALITES as [$pilote, $points, $course, $description, $date]) {
            $infraction = new InfractionEntity();
            $infraction->setPilote($this->getReference('pilote_'.$pilote, PiloteEntity::class));
            $infraction->setPoints($points);
            $infraction->setCourse($course);
            $infraction->setDescription($description);
            $infraction->setDate(new \DateTime($date));

            $manager->persist($infraction);
        }

        foreach (self::AMENDES as [$ecurie, $montant, $course, $description, $date]) {
            $infraction = new InfractionEntity();
            $infraction->setEcurie($this->getReference('ecurie_'.$ecurie, EcurieEntity::class));
            $infraction->setMontant($montant);
            $infraction->setCourse($course);
            $infraction->setDescription($description);
            $infraction->setDate(new \DateTime($date));

            $manager->persist($infraction);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [Pilote::class];
    }
}
