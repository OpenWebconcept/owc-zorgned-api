<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Curl;

use OWC\Api\ZorgNed\Http\Response;
use InvalidArgumentException;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Http\SslCertificatesStore;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

/**
 * Dependency-free HTTP transport for use outside WordPress. Used by
 * ClientFactory::make() as the default RequestClientInterface implementation.
 */
class CurlRequestClient implements RequestClientInterface
{
    protected RequestOptions $options;
    protected SslCertificatesStore $certificates;

    public function __construct(?RequestOptions $options = null)
    {
        $this->options = $options ?: new RequestOptions([]);
    }

    public function get(string $uri, ?RequestOptions $options = null): Response
    {
        $handle = $this->buildHandle($uri, $options);

        $response = curl_exec($handle);

        return $this->handleResponse($response, $handle);
    }

    public function post(string $uri, mixed $body, ?RequestOptions $options = null): Response
    {
        $handle = $this->buildHandle($uri, $options);
        curl_setopt($handle, CURLOPT_POST, true);
        curl_setopt($handle, CURLOPT_POSTFIELDS, $body);

        $response = curl_exec($handle);

        return $this->handleResponse($response, $handle);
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
                . 'to configure the ZorgNed CurlRequestClient.'
            );
        }

        $this->certificates = $store;

        return $this;
    }

    protected function buildHandle(string $uri, ?RequestOptions $options): \CurlHandle
    {
        $merged = $this->mergeRequestOptions($options);

        $handle = curl_init();

        if ($handle === false) {
            throw new CurlRequestError('Unable to initialize a cURL handle.');
        }

        curl_setopt($handle, CURLOPT_URL, $this->buildUri($uri));
        curl_setopt($handle, CURLOPT_HTTPHEADER, $this->buildHeaders($merged));
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_TIMEOUT, (int) ($merged->get('timeout') ?? 15));

        return $this->applyCertificates($handle);
    }

    protected function handleResponse(string|false $response, \CurlHandle $handle): Response
    {
        $error = curl_error($handle);

        if ($error !== '') {
            throw new CurlRequestError($error);
        }

        return CurlClientResponse::fromResponse((string) $response, $handle);
    }

    protected function mergeRequestOptions(?RequestOptions $options = null): RequestOptions
    {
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

    /** @return string[] */
    protected function buildHeaders(RequestOptions $options): array
    {
        $formatted = [];

        foreach ($options->getHeaders() as $header => $value) {
            $formatted[] = $header . ': ' . $value;
        }

        return $formatted;
    }

    protected function applyCertificates(\CurlHandle $handle): \CurlHandle
    {
        if (! isset($this->certificates)) {
            return $handle;
        }

        curl_setopt($handle, CURLOPT_SSLCERT, $this->certificates->getPublicCertificatePath());
        curl_setopt($handle, CURLOPT_SSLKEY, $this->certificates->getPrivateCertificatePath());

        $caCertificatePath = $this->certificates->getCaCertificatePath();

        if ('' !== trim($caCertificatePath)) {
            curl_setopt($handle, CURLOPT_CAINFO, $caCertificatePath);
        }

        return $handle;
    }
}
