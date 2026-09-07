<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Request;

use InvalidArgumentException;

final class AanvragenRequest
{
    public function __construct(
        public readonly string $burgerservicenummer,
        public readonly string $gemeentecode,
        public readonly ?string $regeling = null,
        public readonly ?string $maxeinddatum = null
    ) {
        if (1 !== preg_match('/^\d{8,9}$/', $burgerservicenummer)) {
            throw new InvalidArgumentException('burgerservicenummer must be 8 or 9 digits.');
        }

        if (1 !== preg_match('/^\d{4}$/', $gemeentecode)) {
            throw new InvalidArgumentException('gemeentecode must be a 4-digit CBS code.');
        }
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return array_filter(
            [
                'burgerservicenummer' => $this->burgerservicenummer,
                'gemeentecode' => $this->gemeentecode,
                'regeling' => $this->regeling,
                'maxeinddatum' => $this->maxeinddatum,
            ],
            static fn (?string $value): bool => null !== $value
        );
    }
}
