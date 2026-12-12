<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deletes a federated credential. Tokens of the workloads it named no longer authenticate as the service account, unless another of its federated credentials names them.
 *
 * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\FederatedCredentialsService::delete()
 *
 * @phpstan-type FederatedCredentialDeleteParamsShape = array{id: string}
 */
final class FederatedCredentialDeleteParams implements BaseModel
{
    /** @use SdkModel<FederatedCredentialDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * `new FederatedCredentialDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FederatedCredentialDeleteParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FederatedCredentialDeleteParams)->withID(...)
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
    public static function with(string $id): self
    {
        $self = new self;

        $self['id'] = $id;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }
}
