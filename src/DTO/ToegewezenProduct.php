<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use OWC\Api\ZorgNed\Enum\LeveringsvormEnum;

final class ToegewezenProduct
{
    /**
     * @param Toewijzing[] $toewijzingen
     * @param string[] $betrokkenen
     */
    public function __construct(
        public readonly string $datumIngangGeldigheid,
        public readonly bool $actueel,
        public readonly ?string $datumEindeGeldigheid = null,
        public readonly ?string $datumCheck = null,
        public readonly ?Omvang $omvang = null,
        public readonly ?int $budget = null,
        public readonly ?LeveringsvormEnum $leveringsvorm = null,
        public readonly ?Leverancier $leverancier = null,
        public readonly ?string $toelichting = null,
        public readonly array $toewijzingen = [],
        public readonly array $betrokkenen = []
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['datumIngangGeldigheid'] ?? ''),
            (bool) ($data['actueel'] ?? false),
            $data['datumEindeGeldigheid'] ?? null,
            $data['datumCheck'] ?? null,
            isset($data['omvang']) ? Omvang::fromArray($data['omvang']) : null,
            isset($data['budget']) ? (int) $data['budget'] : null,
            isset($data['leveringsvorm']) ? LeveringsvormEnum::tryFrom((string) $data['leveringsvorm']) : null,
            isset($data['leverancier']) ? Leverancier::fromArray($data['leverancier']) : null,
            $data['toelichting'] ?? null,
            array_map(
                static fn (array $toewijzing): Toewijzing => Toewijzing::fromArray($toewijzing),
                $data['toewijzingen'] ?? []
            ),
            array_values($data['betrokkenen'] ?? [])
        );
    }
}
