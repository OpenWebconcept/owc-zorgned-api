<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Support;

use InvalidArgumentException;

/**
 * A BSN can start with a zero. DigiD returns the BSN as a number, so that leading zero
 * is lost and an 8-digit BSN remains. ZorgNed expects all 9 digits, so the BSN is padded.
 */
final class Burgerservicenummer
{
    private const LENGTH = 9;

    /**
     * @throws InvalidArgumentException When the value is not a BSN of 8 or 9 digits.
     */
    public static function normalize(string $burgerservicenummer): string
    {
        if (1 !== preg_match('/^\d{8,9}$/', $burgerservicenummer)) {
            throw new InvalidArgumentException('burgerservicenummer must be 8 or 9 digits.');
        }

        return str_pad($burgerservicenummer, self::LENGTH, '0', STR_PAD_LEFT);
    }
}
