<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Hulpvraag
{
    public function __construct(
        public readonly string $datumRegistratie
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self((string) ($data['datumRegistratie'] ?? ''));
    }
}
