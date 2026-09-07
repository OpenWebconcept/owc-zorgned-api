<?php

use OWC\Api\ZorgNed\DTO\Aanvraag;
use OWC\Api\ZorgNed\Enum\ResultaatEnum;
use OWC\Api\ZorgNed\Enum\LeveringsvormEnum;

it('maps a full aanvraag response into a typed Aanvraag DTO', function () {
    $data = [
        'identificatie' => 'AANVR-1',
        'procesIdentificatie' => 'PROC-1',
        'casusIdentificatie' => 'CASUS-1',
        'regeling' => ['identificatie' => 'WMO', 'omschrijving' => 'Wet maatschappelijke ondersteuning'],
        'hulpvraag' => ['datumRegistratie' => '2026-01-05'],
        'datumAanmelding' => '2026-01-05',
        'datumAanvraag' => '2026-01-10',
        'beschikking' => [
            'beschikkingNummer' => 12345,
            'datumAfgifte' => '2026-01-20',
            'toelichting' => 'Toegekend voor 1 jaar',
            'beschikteProducten' => [
                [
                    'identificatie' => 'PROD-1',
                    'product' => [
                        'identificatie' => 'P-1',
                        'productsoortCode' => 'HH',
                        'omschrijving' => 'Huishoudelijke hulp',
                    ],
                    'resultaat' => 'toegewezen',
                    'toegewezenProduct' => [
                        'datumIngangGeldigheid' => '2026-02-01',
                        'datumEindeGeldigheid' => '2027-01-31',
                        'actueel' => true,
                        'budget' => null,
                        'leveringsvorm' => 'zin',
                        'leverancier' => ['identificatie' => 'L-1', 'omschrijving' => 'Zorgaanbieder X'],
                        'toewijzingen' => [
                            [
                                'toewijzingNummer' => 'TW-1',
                                'leverancier' => ['identificatie' => 'L-1', 'omschrijving' => 'Zorgaanbieder X'],
                                'ingangsdatum' => '2026-02-01',
                                'einddatum' => '2027-01-31',
                                'leveringen' => [
                                    ['begindatum' => '2026-02-01', 'einddatum' => null],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'documenten' => [
            ['documentidentificatie' => 'DOC-1', 'datumDefinitief' => '2026-01-20T10:00:00'],
        ],
    ];

    $aanvraag = Aanvraag::fromArray($data);

    expect($aanvraag)->toBeInstanceOf(Aanvraag::class)
        ->and($aanvraag->identificatie)->toBe('AANVR-1')
        ->and($aanvraag->regeling->identificatie)->toBe('WMO')
        ->and($aanvraag->beschikking?->beschikkingNummer)->toBe(12345)
        ->and($aanvraag->beschikking?->beschikteProducten[0]->resultaat)->toBe(ResultaatEnum::Toegewezen)
        ->and($aanvraag->beschikking?->beschikteProducten[0]->toegewezenProduct?->leveringsvorm)->toBe(LeveringsvormEnum::Zin)
        ->and($aanvraag->beschikking?->beschikteProducten[0]->toegewezenProduct?->toewijzingen[0]->toewijzingNummer)->toBe('TW-1')
        ->and($aanvraag->beschikking?->beschikteProducten[0]->toegewezenProduct?->toewijzingen[0]->leveringen[0]->begindatum)->toBe('2026-02-01')
        ->and($aanvraag->documenten[0]->documentidentificatie)->toBe('DOC-1');
});

it('tolerates a missing beschikking and documenten', function () {
    $aanvraag = Aanvraag::fromArray([
        'identificatie' => 'AANVR-2',
        'procesIdentificatie' => 'PROC-2',
        'casusIdentificatie' => 'CASUS-2',
        'regeling' => ['identificatie' => 'JEUGDWET', 'omschrijving' => 'Jeugdwet'],
        'hulpvraag' => ['datumRegistratie' => '2026-01-05'],
    ]);

    expect($aanvraag->beschikking)->toBeNull()
        ->and($aanvraag->documenten)->toBe([]);
});
