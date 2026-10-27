<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Request;

use InvalidArgumentException;

final class DocumentRequest
{
    public function __construct(
        public readonly string $burgerservicenummer,
        public readonly string $gemeentecode,
        public readonly string $documentidentificatie
    ) {
        if (1 !== preg_match('/^\d{8,9}$/', $burgerservicenummer)) {
            throw new InvalidArgumentException('burgerservicenummer must be 8 or 9 digits.');
        }

        if (1 !== preg_match('/^\d{4}$/', $gemeentecode)) {
            throw new InvalidArgumentException('gemeentecode must be a 4-digit CBS code.');
        }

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
