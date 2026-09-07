<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\ResourceNotFoundError;

class ResourceNotFoundHandler implements HandlerInterface
{
    public function handle(Response $response): Response
    {
        if (404 !== $response->getResponseCode()) {
            return $response;
        }

        throw ResourceNotFoundError::fromResponse($response);
    }
}
