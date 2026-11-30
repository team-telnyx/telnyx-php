<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ServiceAccountTokenShape from \Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken
 *
 * @phpstan-type ServiceAccountTokenResponseShape = array{
 *   data: ServiceAccountToken|ServiceAccountTokenShape
 * }
 */
final class ServiceAccountTokenResponse implements BaseModel
{
    /** @use SdkModel<ServiceAccountTokenResponseShape> */
    use SdkModel;

    #[Required]
    public ServiceAccountToken $data;

    /**
     * `new ServiceAccountTokenResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServiceAccountTokenResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServiceAccountTokenResponse)->withData(...)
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
     * @param ServiceAccountToken|ServiceAccountTokenShape $data
     */
    public static function with(ServiceAccountToken|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param ServiceAccountToken|ServiceAccountTokenShape $data
     */
    public function withData(ServiceAccountToken|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
