<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Endpoints;

use OWC\Api\ZorgNed\DTO\Document;
use OWC\Api\ZorgNed\DTO\Documentinfo;
use OWC\Api\ZorgNed\Request\DocumentRequest;
use OWC\Api\ZorgNed\Request\DocumentenRequest;

/**
 * POST {base URL}/InkijkAPI/v1/documenten - the documentinfo (without content) of a person.
 * POST {base URL}/InkijkAPI/v1/document - a single document of a person, including its content.
 */
class DocumentenEndpoint extends Endpoint
{
    private const URI_DOCUMENTEN = 'InkijkAPI/v1/documenten';
    private const URI_DOCUMENT = 'InkijkAPI/v1/document';

    /** @return Documentinfo[] */
    public function forPerson(DocumentenRequest $request): array
    {
        $response = $this->handleResponse(
            $this->httpClient->post(
                self::URI_DOCUMENTEN,
                json_encode($request->toArray(), JSON_THROW_ON_ERROR),
                $this->buildRequestOptions()
            )
        );

        $items = $response->getParsedJson()['documenten'] ?? [];

        return array_map(
            static fn (array $item): Documentinfo => Documentinfo::fromArray($item),
            $items
        );
    }

    /**
     * @throws \JsonException
     */
    public function get(DocumentRequest $request): Document
    {
        $response = $this->handleResponse(
            $this->httpClient->post(
                self::URI_DOCUMENT,
                json_encode($request->toArray(), JSON_THROW_ON_ERROR),
                $this->buildRequestOptions()
            )
        );

        return Document::fromArray($response->getParsedJson());
    }
}
