<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ServiceAccountFederatedCredentialShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential
 *
 * @phpstan-type ServiceAccountFederatedCredentialResponseShape = array{
 *   data: ServiceAccountFederatedCredential|ServiceAccountFederatedCredentialShape
 * }
 */
final class ServiceAccountFederatedCredentialResponse implements BaseModel
{
    /** @use SdkModel<ServiceAccountFederatedCredentialResponseShape> */
    use SdkModel;

    #[Required]
    public ServiceAccountFederatedCredential $data;

    /**
     * `new ServiceAccountFederatedCredentialResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServiceAccountFederatedCredentialResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServiceAccountFederatedCredentialResponse)->withData(...)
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
     * @param ServiceAccountFederatedCredential|ServiceAccountFederatedCredentialShape $data
     */
    public static function with(
        ServiceAccountFederatedCredential|array $data
    ): self {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param ServiceAccountFederatedCredential|ServiceAccountFederatedCredentialShape $data
     */
    public function withData(
        ServiceAccountFederatedCredential|array $data
    ): self {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
