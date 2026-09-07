<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\ForbiddenError;

class ForbiddenHandler implements HandlerInterface
{
    public function handle(Response $response): Response
    {
        if (403 !== $response->getResponseCode()) {
            return $response;
        }

        throw ForbiddenError::fromResponse($response);
    }
}
