<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Request;

use InvalidArgumentException;
use OWC\Api\ZorgNed\Support\Burgerservicenummer;
use OWC\Api\ZorgNed\Support\Gemeentecode;

final class DocumentRequest
{
    public readonly string $burgerservicenummer;

    public function __construct(
        string $burgerservicenummer,
        public readonly string $gemeentecode,
        public readonly string $documentidentificatie
    ) {
        $this->burgerservicenummer = Burgerservicenummer::normalize($burgerservicenummer);

        Gemeentecode::assertValid($gemeentecode);

        if ('' === trim($documentidentificatie)) {
            throw new InvalidArgumentException('documentidentificatie must not be empty.');
        }
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return [
            'burgerservicenummer' => $this->burgerservicenummer,
            'gemeentecode' => $this->gemeentecode,
            'documentidentificatie' => $this->documentidentificatie,
        ];
    }
}
