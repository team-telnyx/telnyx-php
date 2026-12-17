<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The fork's manifest names the same object files as its parent; nothing is copied in the bucket. A write token for the fork is minted; the plaintext is shown once here and never stored.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::fork()
 *
 * @phpstan-type RepoForkParamsShape = array{
 *   namespace: string,
 *   name: string,
 *   defaultBranchOnly?: bool|null,
 *   description?: string|null,
 *   readOnly?: bool|null,
 * }
 */
final class RepoForkParams implements BaseModel
{
    /** @use SdkModel<RepoForkParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * name of the fork: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     */
    #[Required]
    public string $name;

    /**
     * with true the fork carries only HEAD and the default branch's ref, not every ref of the parent.
     */
    #[Optional('default_branch_only')]
    public ?bool $defaultBranchOnly;

    #[Optional]
    public ?string $description;

    #[Optional('read_only')]
    public ?bool $readOnly;

    /**
     * `new RepoForkParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoForkParams::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoForkParams)->withNamespace(...)->withName(...)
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
        string $namespace,
        string $name,
        ?bool $defaultBranchOnly = null,
        ?string $description = null,
        ?bool $readOnly = null,
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['name'] = $name;

        null !== $defaultBranchOnly && $self['defaultBranchOnly'] = $defaultBranchOnly;
        null !== $description && $self['description'] = $description;
        null !== $readOnly && $self['readOnly'] = $readOnly;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * name of the fork: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * with true the fork carries only HEAD and the default branch's ref, not every ref of the parent.
     */
    public function withDefaultBranchOnly(bool $defaultBranchOnly): self
    {
        $self = clone $this;
        $self['defaultBranchOnly'] = $defaultBranchOnly;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }
}
