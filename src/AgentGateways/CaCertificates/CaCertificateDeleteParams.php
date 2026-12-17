<?php

declare(strict_types=1);

namespace Telnyx\AgentGateways\CaCertificates;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Removes a CA certificate from the instance and returns it as it was. The gateway restarts once and stops trusting it within about two minutes.
 *
 * @see Telnyx\Services\AgentGateways\CaCertificatesService::delete()
 *
 * @phpstan-type CaCertificateDeleteParamsShape = array{instanceID: string}
 */
final class CaCertificateDeleteParams implements BaseModel
{
    /** @use SdkModel<CaCertificateDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $instanceID;

    /**
     * `new CaCertificateDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CaCertificateDeleteParams::with(instanceID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CaCertificateDeleteParams)->withInstanceID(...)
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
