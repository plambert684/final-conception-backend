<?php

namespace App\DataFixtures;

use App\Entity\Moteur as MoteurEntity;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class Moteur extends Fixture
{
    public const MARQUES = ['Mercedes', 'Ferrari', 'Honda', 'Renault'];

    public function load(ObjectManager $manager): void
    {
        foreach (self::MARQUES as $marque) {
            $moteur = new MoteurEntity();
            $moteur->setMarque($marque);

            $manager->persist($moteur);
            $this->addReference('moteur_'.$marque, $moteur);
        }

        $manager->flush();
    }
}
