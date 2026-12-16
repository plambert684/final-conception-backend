<?php

namespace App\Tests\Entity;

use App\Entity\Ecurie;
use App\Entity\Infraction;
use App\Entity\Pilote;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class InfractionTest extends KernelTestCase
{
    private function violations(Infraction $infraction): int
    {
        return count(static::getContainer()->get(ValidatorInterface::class)->validate($infraction));
    }

    private function infraction(): Infraction
    {
        return (new Infraction())
            ->setCourse('Monaco')
            ->setDescription('Dépassement sous drapeau jaune')
            ->setDate(new \DateTime('2026-05-24'))
            ->setPilote(new Pilote())
            ->setPoints(3);
    }

    public function testValidInfraction(): void
    {
        $this->assertSame(0, $this->violations($this->infraction()));
    }

    public function testPointsCannotExceed12(): void
    {
        $this->assertSame(1, $this->violations($this->infraction()->setPoints(13)));
    }

    public function testCumulPointsPiloteCannotExceed12(): void
    {
        $pilote = new Pilote();
        $pilote->addInfraction($this->infraction()->setPoints(10));

        $this->assertSame(0, $this->violations($this->infraction()->setPilote($pilote)->setPoints(2)));
        $this->assertSame(1, $this->violations($this->infraction()->setPilote($pilote)->setPoints(3)));
    }

    public function testTargetsEitherPiloteOrEcurie(): void
    {
        $this->assertSame(1, $this->violations($this->infraction()->setEcurie(new Ecurie())));
        $this->assertSame(1, $this->violations($this->infraction()->setPilote(null)));
    }

    public function testNeedsPointsOrAmende(): void
    {
        $this->assertSame(1, $this->violations($this->infraction()->setPoints(null)));
        $this->assertSame(0, $this->violations($this->infraction()->setPoints(null)->setMontant(5000)));
    }
}
