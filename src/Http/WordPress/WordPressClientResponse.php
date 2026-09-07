<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\WordPress;

use OWC\Api\ZorgNed\Http\Response;

class WordPressClientResponse extends Response
{
    /** @param array<mixed> $response */
    public static function fromResponse(array $response): self
    {
        return new self(
            isset($response['headers']) ? $response['headers']->getAll() : [],
            $response['response'] ?? [],
            $response['body'] ?? ''
        );
    }
}
