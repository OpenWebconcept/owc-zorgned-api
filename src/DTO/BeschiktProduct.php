<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Enum\ResultaatEnum;
use OWC\Api\ZorgNed\Support\CodeOmschrijving;

final class BeschiktProduct
{
    public function __construct(
        public readonly string $identificatie,
        public readonly Product $product,
        public readonly ?ResultaatEnum $resultaat = null,
        public readonly ?string $externeIdentificatie = null,
        public readonly ?CodeOmschrijving $productCategorie = null,
        public readonly ?ToegewezenProduct $toegewezenProduct = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            Product::fromArray($data['product'] ?? []),
            isset($data['resultaat']) ? ResultaatEnum::tryFrom((string) $data['resultaat']) : null,
            $data['externe_identificatie'] ?? null,
            isset($data['productCategorie']) ? CodeOmschrijving::fromArray($data['productCategorie']) : null,
            isset($data['toegewezenProduct']) ? ToegewezenProduct::fromArray($data['toegewezenProduct']) : null
        );
    }
}
