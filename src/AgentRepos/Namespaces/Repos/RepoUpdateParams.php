<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Changes the fields the body names on a snapshot of the repository and writes the change with one conditional swap of the manifest. A field the body leaves out stays as it is. A repository that changed underneath the snapshot answers 409.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::update()
 *
 * @phpstan-type RepoUpdateParamsShape = array{
 *   namespace: string,
 *   defaultBranch?: string|null,
 *   description?: string|null,
 *   readOnly?: bool|null,
 * }
 */
final class RepoUpdateParams implements BaseModel
{
    /** @use SdkModel<RepoUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * a valid branch name, without its refs/heads/ prefix; does not move HEAD.
     */
    #[Optional('default_branch')]
    public ?string $defaultBranch;

    /**
     * at most 500 characters; an empty string clears it.
     */
    #[Optional]
    public ?string $description;

    /**
     * a present false lifts the flag.
     */
    #[Optional('read_only')]
    public ?bool $readOnly;

    /**
     * `new RepoUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoUpdateParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoUpdateParams)->withNamespace(...)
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
        ?string $defaultBranch = null,
        ?string $description = null,
        ?bool $readOnly = null,
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;

        null !== $defaultBranch && $self['defaultBranch'] = $defaultBranch;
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
     * a valid branch name, without its refs/heads/ prefix; does not move HEAD.
     */
    public function withDefaultBranch(string $defaultBranch): self
    {
        $self = clone $this;
        $self['defaultBranch'] = $defaultBranch;

        return $self;
    }

    /**
     * at most 500 characters; an empty string clears it.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * a present false lifts the flag.
     */
    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }
}
