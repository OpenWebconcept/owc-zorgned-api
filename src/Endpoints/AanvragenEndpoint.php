<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Endpoints;

use OWC\Api\ZorgNed\DTO\Aanvraag;
use OWC\Api\ZorgNed\Request\AanvragenRequest;

/**
 * POST {base URL}/InkijkAPI/v1/aanvragen - the "klantbeeld" endpoint: aanvragen
 * including their beschikking, beschikte producten, toegewezen producten,
 * toewijzingen and documenten.
 */
class AanvragenEndpoint extends Endpoint
{
    private const URI = 'InkijkAPI/v1/aanvragen';

    /** @return Aanvraag[] */
    public function forPerson(AanvragenRequest $request): array
    {
        $response = $this->handleResponse(
            $this->httpClient->post(
                self::URI,
                json_encode($request->toArray(), JSON_THROW_ON_ERROR),
                $this->buildRequestOptions()
            )
        );

        $items = $response->getParsedJson()['_embedded']['aanvraag'] ?? [];

        return array_map(
            static fn (array $item): Aanvraag => Aanvraag::fromArray($item),
            $items
        );
    }
}
