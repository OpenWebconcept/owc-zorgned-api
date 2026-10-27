<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Client;

use OWC\Api\ZorgNed\Endpoints\AanvragenEndpoint;
use OWC\Api\ZorgNed\Endpoints\CodelijstenEndpoint;
use OWC\Api\ZorgNed\Endpoints\DocumentenEndpoint;
use OWC\Api\ZorgNed\Http\RequestClientInterface;

/**
 * Client for the ZorgNed InkijkAPI (read-only "klantbeeld" data).
 *
 * A separate InleesClient (write) is intentionally not implemented yet - see
 * the architecture note in the plugin's README. This class is the extension
 * point for it: it does not share any state with a future InleesClient.
 */
class InkijkClient implements ClientInterface
{
    protected ?AanvragenEndpoint $aanvragenEndpoint = null;
    protected ?CodelijstenEndpoint $codelijstenEndpoint = null;
    protected ?DocumentenEndpoint $documentenEndpoint = null;

    public function __construct(
        protected RequestClientInterface $httpClient,
        protected string $baseUrl
    ) {
    }

    public function getRequestClient(): RequestClientInterface
    {
        return $this->httpClient;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function aanvragen(): AanvragenEndpoint
    {
        return $this->aanvragenEndpoint ??= new AanvragenEndpoint($this);
    }

    public function codelijsten(): CodelijstenEndpoint
    {
        return $this->codelijstenEndpoint ??= new CodelijstenEndpoint($this);
    }

    public function documenten(): DocumentenEndpoint
    {
        return $this->documentenEndpoint ??= new DocumentenEndpoint($this);
    }
}
