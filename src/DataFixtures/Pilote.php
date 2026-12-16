<?php

namespace App\DataFixtures;

use App\Entity\Ecurie as EcurieEntity;
use App\Entity\Pilote as PiloteEntity;
use App\Enum\StatutPilote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class Pilote extends Fixture implements DependentFixtureInterface
{
    public const PILOTES = [
        ['Lewis', 'Hamilton', 'Ferrari', StatutPilote::Titulaire, '2007-03-18'],
        ['Charles', 'Leclerc', 'Ferrari', StatutPilote::Titulaire, '2018-03-25'],
        ['Antonio', 'Giovinazzi', 'Ferrari', StatutPilote::Reserviste, '2017-03-26'],
        ['George', 'Russell', 'Mercedes', StatutPilote::Titulaire, '2019-03-17'],
        ['Kimi', 'Antonelli', 'Mercedes', StatutPilote::Titulaire, '2025-03-16'],
        ['Valtteri', 'Bottas', 'Mercedes', StatutPilote::Reserviste, '2013-03-17'],
        ['Lando', 'Norris', 'McLaren', StatutPilote::Titulaire, '2019-03-17'],
        ['Oscar', 'Piastri', 'McLaren', StatutPilote::Titulaire, '2023-03-05'],
        ['Max', 'Verstappen', 'Red Bull Racing', StatutPilote::Titulaire, '2015-03-15'],
        ['Yuki', 'Tsunoda', 'Red Bull Racing', StatutPilote::Titulaire, '2021-03-28'],
        ['Pierre', 'Gasly', 'Alpine', StatutPilote::Titulaire, '2017-10-01'],
        ['Franco', 'Colapinto', 'Alpine', StatutPilote::Titulaire, '2024-09-01'],
        ['Jack', 'Doohan', 'Alpine', StatutPilote::Reserviste, '2024-12-08'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::PILOTES as [$prenom, $nom, $ecurie, $statut, $dateDebut]) {
            $pilote = new PiloteEntity();
            $pilote->setPrenom($prenom);
            $pilote->setNom($nom);
            $pilote->setStatut($statut);
            $pilote->setDateDebutF1(new \DateTimeImmutable($dateDebut));
            $pilote->setEcurie($this->getReference('ecurie_'.$ecurie, EcurieEntity::class));

            $manager->persist($pilote);
            $this->addReference('pilote_'.$nom, $pilote);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [Ecurie::class];
    }
}
