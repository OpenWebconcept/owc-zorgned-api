<?php

use OWC\Api\ZorgNed\Credentials;
use OWC\Api\ZorgNed\Client\ClientFactory;
use OWC\Api\ZorgNed\Http\Curl\CurlRequestClient;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Tests\Fakes\FakeRequestClient;

it('defaults to the WordPress-free CurlRequestClient when no transport is given', function () {
    $client = ClientFactory::make(new Credentials(), 'https://tenant.zorgned.nl/webservices/api');

    expect($client->getRequestClient())->toBeInstanceOf(CurlRequestClient::class);
});

it('configures mTLS client certificates on the transport when credentials are complete', function () {
    $credentials = ( new Credentials() )
        ->setPublicCertificate( '/certs/public.crt' )
        ->setPrivateCertificate( '/certs/private.key' )
        ->setCaCertificate( '/certs/ca.crt' );

    $httpClient = new FakeRequestClient();

    ClientFactory::make( $credentials, 'https://tenant.zorgned.nl/webservices/api', $httpClient );

    expect( $httpClient->sslCertificates )->not->toBeNull()
        ->and( $httpClient->sslCertificates->getPublicCertificatePath() )->toBe( '/certs/public.crt' )
        ->and( $httpClient->sslCertificates->getPrivateCertificatePath() )->toBe( '/certs/private.key' )
        ->and( $httpClient->sslCertificates->getCaCertificatePath() )->toBe( '/certs/ca.crt' );
} );

it('does not configure certificates when none are set', function () {
    $httpClient = new FakeRequestClient();

    ClientFactory::make( new Credentials(), 'https://tenant.zorgned.nl/webservices/api', $httpClient );

    expect( $httpClient->sslCertificates )->toBeNull();
} );

it('does not configure certificates when only one of the pair is set', function () {
    $credentials = ( new Credentials() )->setPublicCertificate( '/certs/public.crt' );

    $httpClient = new FakeRequestClient();

    ClientFactory::make( $credentials, 'https://tenant.zorgned.nl/webservices/api', $httpClient );

    expect( $httpClient->sslCertificates )->toBeNull();
} );

it('applies the base URI and JSON headers to a transport that is passed in', function () {
    $httpClient = new FakeRequestClient();

    ClientFactory::make( new Credentials(), 'https://tenant.zorgned.nl/webservices/api/', $httpClient );

    $options = $httpClient->getRequestOptions();

    expect( $options->get( 'base_uri' ) )->toBe( 'https://tenant.zorgned.nl/webservices/api' )
        ->and( $options->get( 'timeout' ) )->toBe( 15 )
        ->and( $options->getHeader( 'Content-Type' ) )->toBe( 'application/json' )
        ->and( $options->getHeader( 'Accept' ) )->toBe( 'application/json' );
} );

it('keeps options already set on a transport that is passed in', function () {
    $httpClient = new FakeRequestClient( new RequestOptions( array(
        'timeout' => 30,
        'headers' => array( 'Accept' => 'application/hal+json' ),
    ) ) );

    ClientFactory::make( new Credentials(), 'https://tenant.zorgned.nl/webservices/api', $httpClient );

    $options = $httpClient->getRequestOptions();

    expect( $options->get( 'base_uri' ) )->toBe( 'https://tenant.zorgned.nl/webservices/api' )
        ->and( $options->get( 'timeout' ) )->toBe( 30 )
        ->and( $options->getHeader( 'Accept' ) )->toBe( 'application/hal+json' )
        ->and( $options->getHeader( 'Content-Type' ) )->toBe( 'application/json' );
} );
