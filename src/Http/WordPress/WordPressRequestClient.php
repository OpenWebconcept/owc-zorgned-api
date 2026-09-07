<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\WordPress;

use OWC\Api\ZorgNed\Http\Response;
use InvalidArgumentException;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Http\SslCertificatesStore;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

class WordPressRequestClient implements RequestClientInterface
{
    protected RequestOptions $options;
    protected string $instanceId;

    public function __construct(?RequestOptions $options = null)
    {
        $this->options = $options ?: new RequestOptions([]);
        $this->instanceId = uniqid('owc_zorgned_client_', true);
    }

    public function get(string $uri, ?RequestOptions $options = null): Response
    {
        $response = wp_remote_get(
            $this->buildUri($uri),
            $this->mergeRequestOptions($options)->toArray()
        );

        return $this->handleResponse($response);
    }

    public function post(string $uri, mixed $body, ?RequestOptions $options = null): Response
    {
        $options = $this->mergeRequestOptions($options)->set('body', $body);
        $response = wp_remote_post($this->buildUri($uri), $options->toArray());

        return $this->handleResponse($response);
    }

    public function getRequestOptions(): RequestOptions
    {
        return $this->options;
    }

    public function setRequestOptions(RequestOptions $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function addSslCertificates(SslCertificatesStore $store): self
    {
        if ($store->isIncomplete()) {
            throw new InvalidArgumentException(
                'Missing SSL certificates: both a public and a private certificate are required '
                . 'to configure the ZorgNed WordPressRequestClient.'
            );
        }

        add_filter('http_request_args', $this->getHttpRequestArgsSslCertificatesCallback($store), 10, 1);
        add_action('http_api_curl', $this->getHttpApiCurlSslCertificatesCallback($store), 10, 2);

        return $this;
    }

    /**
     * Configure the WordPress HTTP API trust store for ZorgNed certificate validation.
     */
    protected function getHttpRequestArgsSslCertificatesCallback(SslCertificatesStore $store): \Closure
    {
        return function (array $parsedArgs) use ($store): array {
            // Validate that the request is initiated by this specific client instance. WordPress
            // hooks are global, so without this check certificates from another client instance
            // sharing the same "http_request_args" filter would leak into this request.
            if (($parsedArgs['headers']['_owc_zorgned_client_instance'] ?? null) !== $this->instanceId) {
                return $parsedArgs;
            }

            $caCertificatePath = $store->getCaCertificatePath();

            if ('' === trim($caCertificatePath)) {
                return $parsedArgs;
            }

            $parsedArgs['sslverify'] = true;
            $parsedArgs['sslcertificates'] = $caCertificatePath;

            return $parsedArgs;
        };
    }

    /**
     * Configure the cURL client certificate and private key for mTLS authentication.
     */
    protected function getHttpApiCurlSslCertificatesCallback(SslCertificatesStore $store): \Closure
    {
        return function ($handle, $parsedArgs) use ($store): void {
            // Validate that the request is initiated by this specific client instance. WordPress
            // hooks are global, so without this check certificates from another client instance
            // sharing the same "http_api_curl" action would leak into this request.
            if (($parsedArgs['headers']['_owc_zorgned_client_instance'] ?? null) !== $this->instanceId) {
                return;
            }

            curl_setopt($handle, CURLOPT_SSLCERT, $store->getPublicCertificatePath());
            curl_setopt($handle, CURLOPT_SSLKEY, $store->getPrivateCertificatePath());

            $caCertificatePath = $store->getCaCertificatePath();

            if ('' === trim($caCertificatePath)) {
                return;
            }

            curl_setopt($handle, CURLOPT_CAINFO, $caCertificatePath);
        };
    }

    /**
     * @param \WP_Error|array<mixed> $response
     */
    protected function handleResponse($response): Response
    {
        if (is_wp_error($response)) {
            throw WordPressRequestError::fromWpError($response);
        }

        return WordPressClientResponse::fromResponse($response);
    }

    protected function mergeRequestOptions(?RequestOptions $options = null): RequestOptions
    {
        $this->options->addHeader('_owc_zorgned_client_instance', $this->instanceId);

        if (! $options) {
            return $this->options;
        }

        return $this->options->clone()->merge($options);
    }

    protected function buildUri(string $uri): string
    {
        if ($this->options->has('base_uri')) {
            $uri = rtrim((string) $this->options->get('base_uri'), '/') . '/' . ltrim($uri, '/');
        }

        return $uri;
    }
}
