<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed;

/**
 * Transport-level credentials for a ZorgNed client.
 *
 * Confirmed with the customer: ZorgNed authenticates via mTLS using a client
 * certificate/private key pair (matches the 401 description "geen certificaat,
 * gebruiker onbekend, geen rechten" in the OpenAPI spec). There is no separate
 * API key, bearer token or username - do not add such fields here.
 */
class Credentials
{
    protected string $publicCertificate;
    protected string $privateCertificate;
    protected string $caCertificate;

    public function hasCertificates(): bool
    {
        return isset($this->publicCertificate) && isset($this->privateCertificate);
    }

    public function getPublicCertificate(): string
    {
        return $this->publicCertificate;
    }

    public function getPrivateCertificate(): string
    {
        return $this->privateCertificate;
    }

    public function getCaCertificate(): string
    {
        return $this->caCertificate ?? '';
    }

    public function setPublicCertificate(string $path): self
    {
        $this->publicCertificate = $path;

        return $this;
    }

    public function setPrivateCertificate(string $path): self
    {
        $this->privateCertificate = $path;

        return $this;
    }

    public function setCaCertificate(string $path): self
    {
        $this->caCertificate = $path;

        return $this;
    }

    /** @return array<string, string> */
    public function __debugInfo(): array
    {
        return [
            'publicCertificate' => '',
            'privateCertificate' => '',
            'caCertificate' => '',
        ];
    }
}
