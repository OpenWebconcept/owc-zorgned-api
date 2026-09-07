<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Support\CodeOmschrijving;

final class Levering
{
    public function __construct(
        public readonly ?string $begindatum = null,
        public readonly ?string $einddatum = null,
        public readonly ?CodeOmschrijving $redenBeeindiging = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['begindatum'] ?? null,
            $data['einddatum'] ?? null,
            isset($data['redenBeeindiging']) ? CodeOmschrijving::fromArray($data['redenBeeindiging']) : null
        );
    }
}
