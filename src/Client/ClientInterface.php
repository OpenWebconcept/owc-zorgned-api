<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Client;

use OWC\Api\ZorgNed\Endpoints\AanvragenEndpoint;
use OWC\Api\ZorgNed\Endpoints\CodelijstenEndpoint;
use OWC\Api\ZorgNed\Endpoints\DocumentenEndpoint;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

interface ClientInterface
{
    public function getRequestClient(): RequestClientInterface;
    public function getBaseUrl(): string;
    public function aanvragen(): AanvragenEndpoint;
    public function codelijsten(): CodelijstenEndpoint;
    public function documenten(): DocumentenEndpoint;
}
