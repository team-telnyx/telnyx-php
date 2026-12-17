<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Starts a background job that creates the repository and imports the git source the body names into it, and answers at once with the repository view marked "importing" plus a fresh write token. A namespace that does not exist is created. The token plaintext is shown once here and never stored.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::import()
 *
 * @phpstan-type RepoImportParamsShape = array{
 *   namespace: string,
 *   branch?: string|null,
 *   depth?: int|null,
 *   github?: string|null,
 *   readOnly?: bool|null,
 *   url?: string|null,
 * }
 */
final class RepoImportParams implements BaseModel
{
    /** @use SdkModel<RepoImportParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * the branch to import; the default when absent.
     */
    #[Optional]
    public ?string $branch;

    /**
     * accepted for compatibility; the full history is imported whatever the value. Truncated (shallow) imports are not supported yet.
     */
    #[Optional]
    public ?int $depth;

    /**
     * a GitHub repository as owner/name, imported from https://github.com/owner/name.git. A body names exactly one of url and github.
     */
    #[Optional]
    public ?string $github;

    #[Optional('read_only')]
    public ?bool $readOnly;

    /**
     * the git source to import; the service refuses URLs it does not allow. A body names exactly one of url and github.
     */
    #[Optional]
    public ?string $url;

    /**
     * `new RepoImportParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoImportParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoImportParams)->withNamespace(...)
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
        ?string $branch = null,
        ?int $depth = null,
        ?string $github = null,
        ?bool $readOnly = null,
        ?string $url = null,
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;

        null !== $branch && $self['branch'] = $branch;
        null !== $depth && $self['depth'] = $depth;
        null !== $github && $self['github'] = $github;
        null !== $readOnly && $self['readOnly'] = $readOnly;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * the branch to import; the default when absent.
     */
    public function withBranch(string $branch): self
    {
        $self = clone $this;
        $self['branch'] = $branch;

        return $self;
    }

    /**
     * accepted for compatibility; the full history is imported whatever the value. Truncated (shallow) imports are not supported yet.
     */
    public function withDepth(int $depth): self
    {
        $self = clone $this;
        $self['depth'] = $depth;

        return $self;
    }

    /**
     * a GitHub repository as owner/name, imported from https://github.com/owner/name.git. A body names exactly one of url and github.
     */
    public function withGitHub(string $github): self
    {
        $self = clone $this;
        $self['github'] = $github;

        return $self;
    }

    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }

    /**
     * the git source to import; the service refuses URLs it does not allow. A body names exactly one of url and github.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
