<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class InfractionFiltres
{
    #[Assert\Positive]
    public ?int $ecurie = null;

    #[Assert\Positive]
    public ?int $pilote = null;

    #[Assert\Date]
    public ?string $date = null;
}
