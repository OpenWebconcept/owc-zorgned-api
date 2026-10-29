<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Request;

use OWC\Api\ZorgNed\Support\Burgerservicenummer;
use OWC\Api\ZorgNed\Support\Gemeentecode;

final class DocumentenRequest
{
    public readonly string $burgerservicenummer;

    public function __construct(
        string $burgerservicenummer,
        public readonly string $gemeentecode
    ) {
        $this->burgerservicenummer = Burgerservicenummer::normalize($burgerservicenummer);

        Gemeentecode::assertValid($gemeentecode);
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return [
            'burgerservicenummer' => $this->burgerservicenummer,
            'gemeentecode' => $this->gemeentecode,
        ];
    }
}
