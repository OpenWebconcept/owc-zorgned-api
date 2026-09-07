<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Documentinfo
{
    public function __construct(
        public readonly string $documentidentificatie,
        public readonly string $datumDefinitief,
        public readonly ?string $omschrijving = null,
        public readonly ?string $omschrijvingClientportaal = null,
        public readonly ?string $bestandsnaam = null,
        public readonly ?string $procesIdentificatie = null,
        public readonly ?string $casusIdentificatie = null,
        public readonly ?string $zaakidentificatie = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['documentidentificatie'] ?? ''),
            (string) ($data['datumDefinitief'] ?? ''),
            $data['omschrijving'] ?? null,
            $data['omschrijvingclientportaal'] ?? null,
            $data['bestandsnaam'] ?? null,
            $data['procesIdentificatie'] ?? null,
            $data['casusIdentificatie'] ?? null,
            $data['zaakidentificatie'] ?? null
        );
    }
}
