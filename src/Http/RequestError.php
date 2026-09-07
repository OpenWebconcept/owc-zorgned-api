<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http;

use Exception;

/**
 * Base exception for a failed ZorgNed request.
 *
 * The ZorgNed InkijkAPI/InleesAPI OpenAPI specs do not define a structured
 * error response body (no problem+json schema): every error is just a status
 * code plus a free-text description. This deliberately does not assume any
 * JSON error shape, unlike a typical ZGW/RFC7807 error response.
 */
class RequestError extends Exception
{
    protected ?Response $response = null;

    /** @var array<int, string> */
    protected static array $defaultMessages = [
        400 => 'BadRequest - Fout in data (header of bericht).',
        401 => 'Unauthorized - Geen toegang (geen certificaat, gebruiker onbekend, geen rechten).',
        403 => 'Forbidden - Access is denied.',
        404 => 'Not Found.',
        500 => 'Internal Server Error.',
    ];

    public static function fromResponse(Response $response): static
    {
        $status = $response->getResponseCode() ?? 0;
        $body = trim($response->getBody());

        $message = '' !== $body ? $body : (self::$defaultMessages[$status] ?? 'A ZorgNed request error occurred.');

        $error = new static($message, $status);
        $error->setResponse($response);

        return $error;
    }

    public function setResponse(Response $response): self
    {
        $this->response = $response;

        return $this;
    }

    public function getResponse(): ?Response
    {
        return $this->response;
    }
}
