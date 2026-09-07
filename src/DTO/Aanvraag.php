<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

final class Aanvraag
{
    /** @param Documentinfo[] $documenten */
    public function __construct(
        public readonly string $identificatie,
        public readonly string $procesIdentificatie,
        public readonly string $casusIdentificatie,
        public readonly Regeling $regeling,
        public readonly Hulpvraag $hulpvraag,
        public readonly ?string $datumAanmelding = null,
        public readonly ?string $datumAanvraag = null,
        public readonly ?Proces $procesMelding = null,
        public readonly ?Proces $procesAanvraag = null,
        public readonly ?Beschikking $beschikking = null,
        public readonly array $documenten = []
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['identificatie'] ?? ''),
            (string) ($data['procesIdentificatie'] ?? ''),
            (string) ($data['casusIdentificatie'] ?? ''),
            Regeling::fromArray($data['regeling'] ?? []),
            Hulpvraag::fromArray($data['hulpvraag'] ?? []),
            $data['datumAanmelding'] ?? null,
            $data['datumAanvraag'] ?? null,
            isset($data['procesMelding']) ? Proces::fromArray($data['procesMelding']) : null,
            isset($data['procesAanvraag']) ? Proces::fromArray($data['procesAanvraag']) : null,
            isset($data['beschikking']) ? Beschikking::fromArray($data['beschikking']) : null,
            array_map(
                static fn (array $document): Documentinfo => Documentinfo::fromArray($document),
                $data['documenten'] ?? []
            )
        );
    }
}
