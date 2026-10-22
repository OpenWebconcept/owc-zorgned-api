<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Endpoints;

use InvalidArgumentException;
use OWC\Api\ZorgNed\DTO\Regeling;

/**
 * GET {base URL}/InkijkAPI/v1/codelijsten/{codelijst} - used to resolve which
 * "regeling" identificatie represents Wmo for a given tenant, instead of
 * hardcoding it. See CodelijstEnum in the OpenAPI spec for the full list.
 */
class CodelijstenEndpoint extends Endpoint
{
    private const VALID_CODELIJSTEN = [
        'productcategorie', 'eenheid', 'frequentie', 'gemeente',
        'redenbeeindiging', 'redenwijziging', 'regeling', 'relatiesoort',
        'burgerlijkestaat', 'geslacht', 'opbouwnaam', 'actiestatus', 'afsluitreden',
    ];

    /** @return array<int, array<string, mixed>> */
    public function get(string $codelijst): array
    {
        if (! in_array($codelijst, self::VALID_CODELIJSTEN, true)) {
            throw new InvalidArgumentException(sprintf('Unknown ZorgNed codelijst "%s".', $codelijst));
        }

        $response = $this->handleResponse(
            $this->httpClient->get(
                sprintf('InkijkAPI/v1/codelijsten/%s', $codelijst),
                $this->buildRequestOptions()
            )
        );

        return $response->getParsedJson();
    }

    /** @return Regeling[] */
    public function regelingen(): array
    {
        return array_map(
            static fn (array $item): Regeling => Regeling::fromArray($item),
            $this->get('regeling')
        );
    }
}
