<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams\Type;

/**
 * Adds a federated credential to an active service account. A federated credential names GitHub Actions workflow runs of a repository. A token GitHub signs for one of those runs then authenticates as the service account, when its audience is `https://api.telnyx.com/v2/iam/service_accounts/{id}`, so the workload stores no Telnyx credential.
 *
 * This endpoint takes an API key or a Mission Control Portal session, not an OAuth access token.
 *
 * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\FederatedCredentialsService::create()
 *
 * @phpstan-import-type ServiceAccountFederatedCredentialGitHubParamsShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams
 *
 * @phpstan-type FederatedCredentialCreateParamsShape = array{
 *   params: ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape,
 *   type: Type|value-of<Type>,
 * }
 */
final class FederatedCredentialCreateParams implements BaseModel
{
    /** @use SdkModel<FederatedCredentialCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The GitHub Actions workflow runs a federated credential of type `github` names.
     */
    #[Required]
    public ServiceAccountFederatedCredentialGitHubParams $params;

    /**
     * The platform that signs the workloads' tokens.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new FederatedCredentialCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FederatedCredentialCreateParams::with(params: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FederatedCredentialCreateParams)->withParams(...)->withType(...)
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
     * @param ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape $params
     * @param Type|value-of<Type> $type
     */
    public static function with(
        ServiceAccountFederatedCredentialGitHubParams|array $params,
        Type|string $type,
    ): self {
        $self = new self;

        $self['params'] = $params;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The GitHub Actions workflow runs a federated credential of type `github` names.
     *
     * @param ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape $params
     */
    public function withParams(
        ServiceAccountFederatedCredentialGitHubParams|array $params
    ): self {
        $self = clone $this;
        $self['params'] = $params;

        return $self;
    }

    /**
     * The platform that signs the workloads' tokens.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
