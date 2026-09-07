<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\ServerError;

class ServerErrorHandler implements HandlerInterface
{
    public function handle(Response $response): Response
    {
        if (500 !== $response->getResponseCode()) {
            return $response;
        }

        throw ServerError::fromResponse($response);
    }
}
