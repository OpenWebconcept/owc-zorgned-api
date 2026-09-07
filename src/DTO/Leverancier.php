<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Leverancier
{
    public function __construct(
        public readonly string $identificatie,
        public readonly string $omschrijving,
        public readonly ?string $agbcode = null,
        public readonly ?string $kvk = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            (string) ($data['omschrijving'] ?? ''),
            $data['agbcode'] ?? null,
            $data['kvk'] ?? null
        );
    }
}
