<?php

use OWC\Api\ZorgNed\Client\ClientInterface;
use OWC\Api\ZorgNed\WordPress\ClientProvider;
use OWC\Api\ZorgNed\WordPress\SettingsProvider;
use OWC\Api\ZorgNed\Http\WordPress\WordPressRequestClient;

beforeEach(function () {
    $GLOBALS['__owc_zorgned_options'] = [];
    unset($GLOBALS['zorgnedApiClient']);
});

it('builds no client when no base URL is configured', function () {
    (new ClientProvider())->initializeClient();

    expect($GLOBALS['zorgnedApiClient'])->toBeNull();
});

it('builds a client using the WordPress transport when a base URL is configured', function () {
    $GLOBALS['__owc_zorgned_options'] = [
        SettingsProvider::OPTION_KEY => [
            'zorgned-base-url' => 'https://tenant.zorgned.nl/webservices/api',
        ],
    ];

    (new ClientProvider())->initializeClient();

    expect($GLOBALS['zorgnedApiClient'])->toBeInstanceOf(ClientInterface::class)
        ->and($GLOBALS['zorgnedApiClient']->getRequestClient())->toBeInstanceOf(WordPressRequestClient::class);
});
