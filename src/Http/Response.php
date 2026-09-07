<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http;

class Response
{
    /** @var array<mixed> */
    protected array $json = [];

    /**
     * @param array<mixed> $headers
     * @param array<mixed> $response
     */
    public function __construct(
        protected array $headers,
        protected array $response,
        protected string $body
    ) {
        $this->json = $this->parseAsJson($this->body);
    }

    /** @return array<mixed> */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getContentType(): string
    {
        return $this->headers['content-type'] ?? '';
    }

    public function getResponseCode(): ?int
    {
        return $this->response['code'] ?? null;
    }

    public function getResponseMessage(): ?string
    {
        return $this->response['message'] ?? null;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    /** @return array<mixed> */
    public function getParsedJson(): array
    {
        return $this->json;
    }

    /** @return array<mixed> */
    protected function parseAsJson(string $body): array
    {
        $decoded = json_decode($body, true, 512);

        if (! is_array($decoded)) {
            return [];
        }

        return $decoded;
    }
}
