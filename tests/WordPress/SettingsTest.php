<?php

use OWC\Api\ZorgNed\WordPress\Settings;
use OWC\Api\ZorgNed\WordPress\SettingsProvider;

beforeEach(function () {
    $GLOBALS['__owc_zorgned_options'] = [
        SettingsProvider::OPTION_KEY => [
            'zorgned-gemeentecode' => '0344',
        ],
    ];
});

it('retrieves the correct value for an existing key', function () {
    expect(Settings::get('zorgned-gemeentecode'))->toBe('0344');
});

it('returns an empty string for a non-existing key', function () {
    expect(Settings::get('non-existing-key'))->toBe('');
});

it('returns an empty string when the option is not set at all', function () {
    $GLOBALS['__owc_zorgned_options'] = [];

    expect(Settings::get('zorgned-gemeentecode'))->toBe('');
});
