<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Tests\Fakes;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Http\SslCertificatesStore;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

/**
 * In-memory RequestClientInterface for tests: no WordPress/network dependency.
 */
final class FakeRequestClient implements RequestClientInterface
{
    protected RequestOptions $options;

    /** @var array{code: int, body: string} */
    public array $nextResponse = ['code' => 200, 'body' => '{}'];

    /** @var array<int, array{method: string, url: string, body: mixed}> */
    public array $calls = [];

    public ?SslCertificatesStore $sslCertificates = null;

    public function __construct(?RequestOptions $options = null)
    {
        $this->options = $options ?: new RequestOptions([]);
    }

    public function get(string $url, ?RequestOptions $options = null): Response
    {
        $this->calls[] = ['method' => 'GET', 'url' => $url, 'body' => null];

        return $this->buildResponse();
    }

    public function post(string $url, mixed $body, ?RequestOptions $options = null): Response
    {
        $this->calls[] = ['method' => 'POST', 'url' => $url, 'body' => $body];

        return $this->buildResponse();
    }

    public function setRequestOptions(RequestOptions $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function getRequestOptions(): RequestOptions
    {
        return $this->options;
    }

    public function addSslCertificates(SslCertificatesStore $store): self
    {
        $this->sslCertificates = $store;

        return $this;
    }

    protected function buildResponse(): Response
    {
        return new Response([], ['code' => $this->nextResponse['code']], $this->nextResponse['body']);
    }
}
