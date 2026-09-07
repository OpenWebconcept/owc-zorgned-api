<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Beschikking
{
    /** @param BeschiktProduct[] $beschikteProducten */
    public function __construct(
        public readonly int $beschikkingNummer,
        public readonly ?string $datumAfgifte = null,
        public readonly ?string $toelichting = null,
        public readonly array $beschikteProducten = []
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['beschikkingNummer'] ?? 0),
            $data['datumAfgifte'] ?? null,
            $data['toelichting'] ?? null,
            array_map(
                static fn (array $product): BeschiktProduct => BeschiktProduct::fromArray($product),
                $data['beschikteProducten'] ?? []
            )
        );
    }
}
