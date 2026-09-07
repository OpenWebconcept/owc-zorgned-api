<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\WordPress;

use OWC\Api\ZorgNed\Credentials;
use OWC\Api\ZorgNed\Client\ClientFactory;
use OWC\Api\ZorgNed\Http\WordPress\WordPressRequestClient;

/**
 * Builds a ZorgNed client from the settings registered by SettingsProvider,
 * using WordPress's HTTP API as the transport. The built client is exposed
 * through the OWC\Api\ZorgNed\zorgnedApiClient() helper.
 *
 * ZorgNed has exactly one backend per site, so unlike owc/zgw-api's
 * ApiClientManager, there is only ever a single client to build - no
 * container or named-client registry is needed here.
 */
class ClientProvider
{
    public function register(): void
    {
        add_action('init', $this->initializeClient(...));
    }

    public function initializeClient(): void
    {
        $baseUrl = (string) Settings::get('zorgned-base-url');

        $GLOBALS['zorgnedApiClient'] = '' === trim($baseUrl)
            ? null
            : ClientFactory::make($this->getCredentials(), $baseUrl, new WordPressRequestClient());
    }

    protected function getCredentials(): Credentials
    {
        $credentials = new Credentials();

        $public = (string) Settings::get('zorgned-ssl-public-cert-file');
        $private = (string) Settings::get('zorgned-ssl-private-cert-file');
        $ca = (string) Settings::get('zorgned-ssl-ca-cert-file');

        if ('' !== $public && '' !== $private) {
            $credentials->setPublicCertificate($public);
            $credentials->setPrivateCertificate($private);
            $credentials->setCaCertificate($ca);
        }

        return $credentials;
    }
}
