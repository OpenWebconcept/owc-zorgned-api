<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Enum;

/**
 * zin = zorg in natura, pgb = persoonsgebonden budget, fin = financiële
 * tegemoetkoming, omniet = om niet, rentelozelening/rentedragendelening = lening.
 */
enum LeveringsvormEnum: string
{
    case Zin = 'zin';
    case Pgb = 'pgb';
    case Fin = 'fin';
    case Omniet = 'omniet';
    case RenteLozeLening = 'rentelozelening';
    case RenteDragendeLening = 'rentedragendelening';
}
