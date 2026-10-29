<?php

use OWC\Api\ZorgNed\DTO\BeschiktProduct;
use OWC\Api\ZorgNed\DTO\ToegewezenProduct;
use OWC\Api\ZorgNed\Enum\LeveringsvormEnum;
use OWC\Api\ZorgNed\Enum\ResultaatEnum;
use OWC\Api\ZorgNed\Support\EnumValue;

afterEach(function () {
    EnumValue::onUnknownValue(null);
});

it('maps a known value onto the enum case without reporting', function () {
    $reported = [];
    EnumValue::onUnknownValue(function (string $message) use (&$reported) {
        $reported[] = $message;
    });

    expect(EnumValue::tryFrom(LeveringsvormEnum::class, 'pgb', 'leveringsvorm'))->toBe(LeveringsvormEnum::Pgb)
        ->and($reported)->toBe([]);
});

it('returns null without reporting for a missing value', function (mixed $value) {
    $reported = [];
    EnumValue::onUnknownValue(function (string $message) use (&$reported) {
        $reported[] = $message;
    });

    expect(EnumValue::tryFrom(ResultaatEnum::class, $value, 'resultaat'))->toBeNull()
        ->and($reported)->toBe([]);
})->with([
    'null' => [null],
    'empty string' => [''],
]);

it('reports an unknown value to the registered handler', function () {
    $reported = [];
    EnumValue::onUnknownValue(function (string $message, string $field, string $value) use (&$reported) {
        $reported[] = [$message, $field, $value];
    });

    expect(EnumValue::tryFrom(ResultaatEnum::class, 'ingetrokken', 'resultaat'))->toBeNull()
        ->and($reported)->toBe([
            ['Unknown ZorgNed value "ingetrokken" for "resultaat", the value is ignored.', 'resultaat', 'ingetrokken'],
        ]);
});

it('triggers a notice for an unknown value when no handler is registered', function () {
    $notices = [];
    set_error_handler(function (int $errno, string $errstr) use (&$notices) {
        $notices[] = [$errno, $errstr];

        return true;
    });

    try {
        EnumValue::tryFrom(LeveringsvormEnum::class, 'voucher', 'leveringsvorm');
    } finally {
        restore_error_handler();
    }

    expect($notices)->toBe([
        [E_USER_NOTICE, 'Unknown ZorgNed value "voucher" for "leveringsvorm", the value is ignored.'],
    ]);
});

it('reports unknown enum values from the DTOs', function () {
    $fields = [];
    EnumValue::onUnknownValue(function (string $message, string $field) use (&$fields) {
        $fields[] = $field;
    });

    $product = BeschiktProduct::fromArray(['resultaat' => 'ingetrokken', 'product' => []]);
    $toegewezen = ToegewezenProduct::fromArray(['leveringsvorm' => 'voucher']);

    expect($product->resultaat)->toBeNull()
        ->and($toegewezen->leveringsvorm)->toBeNull()
        ->and($fields)->toBe(['resultaat', 'leveringsvorm']);
});

it('keeps the raw API value in the DTOs, also for an unknown value', function () {
    EnumValue::onUnknownValue(static fn () => null);

    $known = BeschiktProduct::fromArray(['resultaat' => 'toegewezen', 'product' => []]);
    $unknown = BeschiktProduct::fromArray(['resultaat' => 'ingetrokken', 'product' => []]);
    $missing = ToegewezenProduct::fromArray([]);
    $unknownLeveringsvorm = ToegewezenProduct::fromArray(['leveringsvorm' => 'voucher']);

    expect($known->resultaatCode)->toBe('toegewezen')
        ->and($unknown->resultaatCode)->toBe('ingetrokken')
        ->and($missing->leveringsvormCode)->toBeNull()
        ->and($unknownLeveringsvorm->leveringsvormCode)->toBe('voucher');
});
