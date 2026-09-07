<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Support;

/**
 * Small reusable {code, omschrijving} value object. ZorgNed uses this exact
 * shape for several distinct codelist concepts (Eenheid, Frequentie,
 * ProductCategorie, RedenWijziging, RedenBeeindiging) - modeled once here
 * instead of five near-identical classes.
 */
final class CodeOmschrijving
{
    public function __construct(
        public readonly string $code,
        public readonly string $omschrijving
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['code'] ?? ''),
            (string) ($data['omschrijving'] ?? '')
        );
    }
}
