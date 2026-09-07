<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\BadRequestError;

class BadRequestHandler implements HandlerInterface
{
    public function handle(Response $response): Response
    {
        if (400 !== $response->getResponseCode()) {
            return $response;
        }

        throw BadRequestError::fromResponse($response);
    }
}
