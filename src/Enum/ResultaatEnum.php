<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Enum;

enum ResultaatEnum: string
{
    case Toegewezen = 'toegewezen';
    case Afgewezen = 'afgewezen';
}
