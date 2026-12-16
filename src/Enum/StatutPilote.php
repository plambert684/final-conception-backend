<?php

namespace App\Enum;

enum StatutPilote: string
{
    case Titulaire = 'titulaire';
    case Reserviste = 'reserviste';
    case Suspendu = 'suspendu';
}
