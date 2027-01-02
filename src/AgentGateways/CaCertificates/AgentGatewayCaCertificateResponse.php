<?php

declare(strict_types=1);

namespace Telnyx\AgentGateways\CaCertificates;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type AgentGatewayCaCertificateShape from \Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificate
 *
 * @phpstan-type AgentGatewayCaCertificateResponseShape = array{
 *   data: AgentGatewayCaCertificate|AgentGatewayCaCertificateShape
 * }
 */
final class AgentGatewayCaCertificateResponse implements BaseModel
{
    /** @use SdkModel<AgentGatewayCaCertificateResponseShape> */
    use SdkModel;

    /**
     * A custom CA certificate trusted by an Agent Gateway instance for outbound HTTPS calls.
     */
    #[Required]
    public AgentGatewayCaCertificate $data;

    /**
     * `new AgentGatewayCaCertificateResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AgentGatewayCaCertificateResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AgentGatewayCaCertificateResponse)->withData(...)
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
     *
     * @param AgentGatewayCaCertificate|AgentGatewayCaCertificateShape $data
     */
    public static function with(AgentGatewayCaCertificate|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * A custom CA certificate trusted by an Agent Gateway instance for outbound HTTPS calls.
     *
     * @param AgentGatewayCaCertificate|AgentGatewayCaCertificateShape $data
     */
    public function withData(AgentGatewayCaCertificate|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
