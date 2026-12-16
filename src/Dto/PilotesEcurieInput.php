<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class PilotesEcurieInput
{
    #[Assert\NotNull]
    #[Assert\All([new Assert\Positive()])]
    public array $pilotes = [];
}
