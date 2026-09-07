<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Product
{
    public function __construct(
        public readonly string $identificatie,
        public readonly string $productsoortCode,
        public readonly string $omschrijving,
        public readonly ?string $productCode = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            (string) ($data['productsoortCode'] ?? ''),
            (string) ($data['omschrijving'] ?? ''),
            $data['productCode'] ?? null
        );
    }
}
