<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http;

/**
 * Plain value object for the client certificate paths used for mTLS authentication
 * against ZorgNed. Never hardcode paths: instances are built from configuration.
 */
class SslCertificatesStore
{
    public function __construct(
        protected string $publicKeyPath,
        protected string $privateKeyPath,
        protected string $caCertificatePath = ''
    ) {
    }

    public function getPublicCertificatePath(): string
    {
        return $this->publicKeyPath;
    }

    public function getPrivateCertificatePath(): string
    {
        return $this->privateKeyPath;
    }

    public function getCaCertificatePath(): string
    {
        return $this->caCertificatePath;
    }

    public function isIncomplete(): bool
    {
        return '' === trim($this->publicKeyPath) || '' === trim($this->privateKeyPath);
    }
}
