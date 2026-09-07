<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Support\CodeOmschrijving;

final class Toewijzing
{
    /** @param Levering[] $leveringen */
    public function __construct(
        public readonly string $toewijzingNummer,
        public readonly Leverancier $leverancier,
        public readonly ?string $toewijzingsDatumTijd = null,
        public readonly ?string $ingangsdatum = null,
        public readonly ?string $einddatum = null,
        public readonly ?string $datumOpdracht = null,
        public readonly ?string $referentieAanbieder = null,
        public readonly ?CodeOmschrijving $redenWijziging = null,
        public readonly array $leveringen = []
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['toewijzingNummer'] ?? ''),
            Leverancier::fromArray($data['leverancier'] ?? []),
            $data['toewijzingsDatumTijd'] ?? null,
            $data['ingangsdatum'] ?? null,
            $data['einddatum'] ?? null,
            $data['datumOpdracht'] ?? null,
            $data['referentieAanbieder'] ?? null,
            isset($data['redenWijziging']) ? CodeOmschrijving::fromArray($data['redenWijziging']) : null,
            array_map(
                static fn (array $levering): Levering => Levering::fromArray($levering),
                $data['leveringen'] ?? []
            )
        );
    }
}
