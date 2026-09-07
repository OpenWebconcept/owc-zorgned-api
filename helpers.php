<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed {

    use RuntimeException;
    use OWC\Api\ZorgNed\Client\ClientInterface;

    /**
     * Resolves the client built by WordPress\ClientProvider from the settings
     * page. Returns null when the ZorgNed connection is not configured yet
     * (e.g. no base URL filled in). Throws when the provider was never
     * registered - that's a setup mistake, not a configuration one.
     */
    function zorgnedApiClient(): ?ClientInterface
    {
        if (! array_key_exists('zorgnedApiClient', $GLOBALS)) {
            throw new RuntimeException(
                'No ZorgNed API client available: register OWC\Api\ZorgNed\WordPress\ClientProvider '
                . '(e.g. on "plugins_loaded") before calling zorgnedApiClient().'
            );
        }

        return $GLOBALS['zorgnedApiClient'];
    }

    function zorgnedSetting(string $key): mixed
    {
        return WordPress\Settings::get($key);
    }
}
