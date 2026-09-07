<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\UnauthorizedError;

class UnauthorizedHandler implements HandlerInterface
{
    public function handle(Response $response): Response
    {
        if (401 !== $response->getResponseCode()) {
            return $response;
        }

        throw UnauthorizedError::fromResponse($response);
    }
}
