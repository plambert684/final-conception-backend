<?php

namespace App\DataFixtures;

use App\Entity\Ecurie as EcurieEntity;
use App\Entity\Moteur as MoteurEntity;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class Ecurie extends Fixture implements DependentFixtureInterface
{
    public const ECURIES = [
        'Mercedes' => 'Mercedes',
        'McLaren' => 'Mercedes',
        'Ferrari' => 'Ferrari',
        'Red Bull Racing' => 'Honda',
        'Alpine' => 'Renault',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::ECURIES as $nom => $marque) {
            $ecurie = new EcurieEntity();
            $ecurie->setNom($nom);
            $ecurie->setMoteur($this->getReference('moteur_'.$marque, MoteurEntity::class));

            $manager->persist($ecurie);
            $this->addReference('ecurie_'.$nom, $ecurie);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [Moteur::class];
    }
}
