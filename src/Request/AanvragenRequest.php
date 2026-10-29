<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Request;

use OWC\Api\ZorgNed\Support\Burgerservicenummer;
use OWC\Api\ZorgNed\Support\Gemeentecode;

final class AanvragenRequest
{
    public readonly string $burgerservicenummer;

    public function __construct(
        string $burgerservicenummer,
        public readonly string $gemeentecode,
        public readonly ?string $regeling = null,
        public readonly ?string $maxeinddatum = null
    ) {
        $this->burgerservicenummer = Burgerservicenummer::normalize($burgerservicenummer);

        Gemeentecode::assertValid($gemeentecode);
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
