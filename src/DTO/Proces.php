<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Support\CodeOmschrijving;

final class Proces
{
    public function __construct(
        public readonly string $identificatie,
        public readonly string $omschrijving,
        public readonly string $datumStart,
        public readonly ?string $datumAfsluiten = null,
        public readonly ?CodeOmschrijving $redenAfsluiten = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            (string) ($data['omschrijving'] ?? ''),
            (string) ($data['datumStart'] ?? ''),
            $data['datumAfsluiten'] ?? null,
            isset($data['redenAfsluiten']) ? CodeOmschrijving::fromArray($data['redenAfsluiten']) : null
        );
    }
}
