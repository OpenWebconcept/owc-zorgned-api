<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\DTO;

use UnexpectedValueException;

/**
 * A single document including its content, as returned by the document endpoint.
 * The metadata of a document (without content) is represented by Documentinfo.
 */
final class Document
{
    public function __construct(
        public readonly string $inhoud,
        public readonly string $mimetype,
        public readonly ?string $omschrijving = null,
        public readonly ?string $omschrijvingClientportaal = null
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['inhoud'] ?? ''),
            (string) ($data['mimetype'] ?? ''),
            $data['omschrijving'] ?? null,
            $data['omschrijvingclientportaal'] ?? null
        );
    }

    /**
     * The binary document content; "inhoud" is base64 encoded in the API response.
     */
    public function getDecodedInhoud(): string
    {
        $decoded = base64_decode($this->inhoud, true);

        if (false === $decoded) {
            throw new UnexpectedValueException('The document inhoud is not valid base64.');
        }

        return $decoded;
    }
}
