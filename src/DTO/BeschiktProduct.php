<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Enum\ResultaatEnum;
use OWC\Api\ZorgNed\Support\CodeOmschrijving;
use OWC\Api\ZorgNed\Support\EnumValue;

final class BeschiktProduct
{
    public function __construct(
        public readonly string $identificatie,
        public readonly Product $product,
        public readonly ?ResultaatEnum $resultaat = null,
        public readonly ?string $externeIdentificatie = null,
        public readonly ?CodeOmschrijving $productCategorie = null,
        public readonly ?ToegewezenProduct $toegewezenProduct = null,
        public readonly ?string $resultaatCode = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            Product::fromArray($data['product'] ?? []),
            EnumValue::tryFrom(ResultaatEnum::class, $data['resultaat'] ?? null, 'resultaat'),
            $data['externe_identificatie'] ?? null,
            isset($data['productCategorie']) ? CodeOmschrijving::fromArray($data['productCategorie']) : null,
            isset($data['toegewezenProduct']) ? ToegewezenProduct::fromArray($data['toegewezenProduct']) : null,
            EnumValue::code($data['resultaat'] ?? null)
        );
    }
}
