<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Support;

use InvalidArgumentException;

/**
 * The gemeentecode is the 4-digit CBS code of a municipality, e.g. 0344 for Utrecht.
 */
final class Gemeentecode
{
    /**
     * @throws InvalidArgumentException When the value is not a 4-digit code.
     */
    public static function assertValid(string $gemeentecode): void
    {
        if (1 !== preg_match('/^\d{4}$/', $gemeentecode)) {
            throw new InvalidArgumentException('gemeentecode must be a 4-digit CBS code.');
        }
    }
}
