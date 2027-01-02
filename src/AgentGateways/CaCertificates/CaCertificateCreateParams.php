<?php

declare(strict_types=1);

namespace Telnyx\AgentGateways\CaCertificates;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Adds a PEM-encoded CA certificate to the instance's trust store. One CA list applies to the whole instance (up to 10 certificates) and is trusted for every outbound HTTPS call the gateway makes. Adding a certificate restarts the gateway once and takes effect within about two minutes. Instances on a chart before `0.3.21` need an upgrade first.
 *
 * @see Telnyx\Services\AgentGateways\CaCertificatesService::create()
 *
 * @phpstan-type CaCertificateCreateParamsShape = array{
 *   certificate: string, name: string
 * }
 */
final class CaCertificateCreateParams implements BaseModel
{
    /** @use SdkModel<CaCertificateCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A single PEM-encoded X.509 CA certificate (`-----BEGIN CERTIFICATE-----` ... `-----END CERTIFICATE-----`).
     */
    #[Required]
    public string $certificate;

    /**
     * A human-readable label for the CA certificate.
     */
    #[Required]
    public string $name;

    /**
     * `new CaCertificateCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CaCertificateCreateParams::with(certificate: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CaCertificateCreateParams)->withCertificate(...)->withName(...)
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
    public static function with(string $certificate, string $name): self
    {
        $self = new self;

        $self['certificate'] = $certificate;
        $self['name'] = $name;

        return $self;
    }

    /**
     * A single PEM-encoded X.509 CA certificate (`-----BEGIN CERTIFICATE-----` ... `-----END CERTIFICATE-----`).
     */
    public function withCertificate(string $certificate): self
    {
        $self = clone $this;
        $self['certificate'] = $certificate;

        return $self;
    }

    /**
     * A human-readable label for the CA certificate.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
