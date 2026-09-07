<?php

use function OWC\Api\ZorgNed\zorgnedSetting;
use function OWC\Api\ZorgNed\zorgnedApiClient;

use OWC\Api\ZorgNed\WordPress\SettingsProvider;

beforeEach(function () {
    $GLOBALS['__owc_zorgned_options'] = [];
    unset($GLOBALS['zorgnedApiClient']);
});

it('throws when the ClientProvider was never registered', function () {
    zorgnedApiClient();
})->throws(RuntimeException::class);

it('returns the client stored by the ClientProvider', function () {
    $GLOBALS['zorgnedApiClient'] = null;

    expect(zorgnedApiClient())->toBeNull();
});

it('reads a setting through the WordPress\Settings helper', function () {
    $GLOBALS['__owc_zorgned_options'] = [
        SettingsProvider::OPTION_KEY => ['zorgned-gemeentecode' => '0344'],
    ];

    expect(zorgnedSetting('zorgned-gemeentecode'))->toBe('0344');
});
