<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Support\CodeOmschrijving;

final class Omvang
{
    public function __construct(
        public readonly int $volume,
        public readonly string $omschrijving,
        public readonly ?CodeOmschrijving $eenheid = null,
        public readonly ?CodeOmschrijving $frequentie = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['volume'] ?? 0),
            (string) ($data['omschrijving'] ?? ''),
            isset($data['eenheid']) ? CodeOmschrijving::fromArray($data['eenheid']) : null,
            isset($data['frequentie']) ? CodeOmschrijving::fromArray($data['frequentie']) : null
        );
    }
}
