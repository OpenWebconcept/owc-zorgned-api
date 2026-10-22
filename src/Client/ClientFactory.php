<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Client;

use OWC\Api\ZorgNed\Credentials;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Http\SslCertificatesStore;
use OWC\Api\ZorgNed\Http\RequestClientInterface;
use OWC\Api\ZorgNed\Http\Curl\CurlRequestClient;

/**
 * Builds a configured InkijkClient.
 *
 * Unlike owc/zgw-api (which uses a DI container internally to support many
 * pluggable zaaksysteem suppliers), ZorgNed has exactly one backend, so a
 * single factory method is sufficient - a container would be unwarranted
 * complexity here.
 *
 * No WordPress function is called unless $httpClient is omitted or a
 * WordPressRequestClient is passed explicitly: the default transport is the
 * dependency-free CurlRequestClient, so this factory works standalone. The
 * WordPress\ClientProvider passes a WordPressRequestClient explicitly to
 * integrate with WordPress's HTTP API (proxy settings, filters, etc).
 */
class ClientFactory
{
    public static function make(
        Credentials $credentials,
        string $baseUrl,
        ?RequestClientInterface $httpClient = null
    ): InkijkClient {
        $defaults = [
            'base_uri' => rtrim($baseUrl, '/'),
            'timeout' => 15,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ];

        if (null === $httpClient) {
            $httpClient = new CurlRequestClient(new RequestOptions($defaults));
        } else {
            // A transport passed in (e.g. the WordPressRequestClient) needs the same
            // defaults, otherwise requests go out without base URI and JSON headers.
            // Options already set on the transport take precedence.
            $httpClient->setRequestOptions(new RequestOptions(array_replace_recursive(
                $defaults,
                $httpClient->getRequestOptions()->toArray()
            )));
        }

        if ($credentials->hasCertificates()) {
            $httpClient->addSslCertificates(new SslCertificatesStore(
                $credentials->getPublicCertificate(),
                $credentials->getPrivateCertificate(),
                $credentials->getCaCertificate()
            ));
        }

        return new InkijkClient($httpClient, rtrim($baseUrl, '/'));
    }
}
