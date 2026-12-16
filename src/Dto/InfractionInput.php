<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class InfractionInput
{
    #[Assert\Positive]
    public ?int $pilote = null;

    #[Assert\Positive]
    public ?int $ecurie = null;

    public ?int $points = null;

    public ?int $montant = null;

    #[Assert\NotBlank]
    public ?string $course = null;

    #[Assert\NotBlank]
    public ?string $description = null;

    #[Assert\NotBlank]
    #[Assert\Date]
    public ?string $date = null;
}
