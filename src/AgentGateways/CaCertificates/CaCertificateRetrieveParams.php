<?php

declare(strict_types=1);

namespace Telnyx\AgentGateways\CaCertificates;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Returns one CA certificate trusted by the instance.
 *
 * @see Telnyx\Services\AgentGateways\CaCertificatesService::retrieve()
 *
 * @phpstan-type CaCertificateRetrieveParamsShape = array{instanceID: string}
 */
final class CaCertificateRetrieveParams implements BaseModel
{
    /** @use SdkModel<CaCertificateRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $instanceID;

    /**
     * `new CaCertificateRetrieveParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CaCertificateRetrieveParams::with(instanceID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CaCertificateRetrieveParams)->withInstanceID(...)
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
    public static function with(string $instanceID): self
    {
        $self = new self;

        $self['instanceID'] = $instanceID;

        return $self;
    }

    public function withInstanceID(string $instanceID): self
    {
        $self = clone $this;
        $self['instanceID'] = $instanceID;

        return $self;
    }
}
