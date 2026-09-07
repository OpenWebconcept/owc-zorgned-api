<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

use OWC\Api\ZorgNed\Http\Response;

interface HandlerInterface
{
    public function handle(Response $response): Response;
}
