<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Curl;

use OWC\Api\ZorgNed\Http\Response;

class CurlClientResponse extends Response
{
    public static function fromResponse(string $response, \CurlHandle $handle): self
    {
        return new self(
            [], // No headers.
            ['code' => curl_getinfo($handle, CURLINFO_HTTP_CODE)],
            $response
        );
    }
}
