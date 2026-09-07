<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

/**
 * The "regeling" (regulation/wet) an Aanvraag is filed under. Per the OpenAPI
 * spec this is NOT a fixed enum: it is a free-text, per-tenant configurable
 * value. Which identificatie represents "Wmo" must be resolved via the
 * codelijsten endpoint (or configuration) - never hardcode a value here.
 *
 * @see \OWC\Api\ZorgNed\Endpoints\CodelijstenEndpoint
 */
final class Regeling
{
    public function __construct(
        public readonly string $identificatie,
        public readonly string $omschrijving
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            (string) ($data['omschrijving'] ?? '')
        );
    }
}
