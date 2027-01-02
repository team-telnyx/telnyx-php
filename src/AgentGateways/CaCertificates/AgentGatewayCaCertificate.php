<?php

declare(strict_types=1);

namespace Telnyx\AgentGateways\CaCertificates;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A custom CA certificate trusted by an Agent Gateway instance for outbound HTTPS calls.
 *
 * @phpstan-type AgentGatewayCaCertificateShape = array{
 *   id: string,
 *   certificate: string,
 *   createdAt: \DateTimeInterface,
 *   expiresAt: \DateTimeInterface,
 *   fingerprintSha256: string,
 *   name: string,
 * }
 */
final class AgentGatewayCaCertificate implements BaseModel
{
    /** @use SdkModel<AgentGatewayCaCertificateShape> */
    use SdkModel;

    /**
     * The CA certificate's unique identifier.
     */
    #[Required]
    public string $id;

    /**
     * The normalized PEM-encoded X.509 CA certificate.
     */
    #[Required]
    public string $certificate;

    /**
     * When the certificate was added to the instance.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The certificate's `notAfter` expiration timestamp.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * Lowercase hexadecimal SHA-256 fingerprint of the certificate.
     */
    #[Required('fingerprint_sha256')]
    public string $fingerprintSha256;

    /**
     * The label given when the certificate was added.
     */
    #[Required]
    public string $name;

    /**
     * `new AgentGatewayCaCertificate()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AgentGatewayCaCertificate::with(
     *   id: ...,
     *   certificate: ...,
     *   createdAt: ...,
     *   expiresAt: ...,
     *   fingerprintSha256: ...,
     *   name: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AgentGatewayCaCertificate)
     *   ->withID(...)
     *   ->withCertificate(...)
     *   ->withCreatedAt(...)
     *   ->withExpiresAt(...)
     *   ->withFingerprintSha256(...)
     *   ->withName(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string $id,
        string $certificate,
        \DateTimeInterface $createdAt,
        \DateTimeInterface $expiresAt,
        string $fingerprintSha256,
        string $name,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['certificate'] = $certificate;
        $self['createdAt'] = $createdAt;
        $self['expiresAt'] = $expiresAt;
        $self['fingerprintSha256'] = $fingerprintSha256;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The CA certificate's unique identifier.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The normalized PEM-encoded X.509 CA certificate.
     */
    public function withCertificate(string $certificate): self
    {
        $self = clone $this;
        $self['certificate'] = $certificate;

        return $self;
    }

    /**
     * When the certificate was added to the instance.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The certificate's `notAfter` expiration timestamp.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * Lowercase hexadecimal SHA-256 fingerprint of the certificate.
     */
    public function withFingerprintSha256(string $fingerprintSha256): self
    {
        $self = clone $this;
        $self['fingerprintSha256'] = $fingerprintSha256;

        return $self;
    }

    /**
     * The label given when the certificate was added.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
