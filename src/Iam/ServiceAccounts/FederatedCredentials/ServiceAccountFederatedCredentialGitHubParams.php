<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * The GitHub Actions workflow runs a federated credential of type `github` names.
 *
 * @phpstan-type ServiceAccountFederatedCredentialGitHubParamsShape = array{
 *   owner: string, repository: string, ref?: string|null
 * }
 */
final class ServiceAccountFederatedCredentialGitHubParams implements BaseModel
{
    /** @use SdkModel<ServiceAccountFederatedCredentialGitHubParamsShape> */
    use SdkModel;

    /**
     * The name of the GitHub user or organization that owns the repository, compared without regard to case.
     */
    #[Required]
    public string $owner;

    /**
     * The repository's name, without the owner, compared without regard to case.
     */
    #[Required]
    public string $repository;

    /**
     * The Git ref the workflow must run on, such as `refs/heads/main`. Leave it out for any ref.
     */
    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * `new ServiceAccountFederatedCredentialGitHubParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServiceAccountFederatedCredentialGitHubParams::with(owner: ..., repository: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServiceAccountFederatedCredentialGitHubParams)
     *   ->withOwner(...)
     *   ->withRepository(...)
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
        string $owner,
        string $repository,
        string|Omitted|null $ref = Omitted::VALUE
    ): self {
        $self = new self;

        $self['owner'] = $owner;
        $self['repository'] = $repository;

        Omitted::VALUE !== $ref && $self['ref'] = $ref;

        return $self;
    }

    /**
     * The name of the GitHub user or organization that owns the repository, compared without regard to case.
     */
    public function withOwner(string $owner): self
    {
        $self = clone $this;
        $self['owner'] = $owner;

        return $self;
    }

    /**
     * The repository's name, without the owner, compared without regard to case.
     */
    public function withRepository(string $repository): self
    {
        $self = clone $this;
        $self['repository'] = $repository;

        return $self;
    }

    /**
     * The Git ref the workflow must run on, such as `refs/heads/main`. Leave it out for any ref.
     */
    public function withRef(?string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
