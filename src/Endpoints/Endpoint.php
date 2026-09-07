<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Endpoints;

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Handlers\Stack;
use OWC\Api\ZorgNed\Client\ClientInterface;
use OWC\Api\ZorgNed\Http\RequestOptions;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

abstract class Endpoint
{
    protected RequestClientInterface $httpClient;
    protected Stack $responseHandlers;

    public function __construct(protected ClientInterface $client)
    {
        $this->httpClient = $client->getRequestClient();
        $this->responseHandlers = Stack::create();
    }

    protected function handleResponse(Response $response): Response
    {
        foreach ($this->responseHandlers->get() as $handler) {
            $response = $handler->handle($response);
        }

        return $response;
    }

    protected function buildRequestOptions(): RequestOptions
    {
        return new RequestOptions();
    }
}
