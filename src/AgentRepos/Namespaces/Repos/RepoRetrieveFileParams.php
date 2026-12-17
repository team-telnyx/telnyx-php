<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Answers the bytes of the file at the path query parameter in the commit the ref resolves to, as application/octet-stream.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveFile()
 *
 * @phpstan-type RepoRetrieveFileParamsShape = array{
 *   namespace: string, path: string, ref?: string|null
 * }
 */
final class RepoRetrieveFileParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveFileParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * the path of the file in the commit's tree.
     */
    #[Required]
    public string $path;

    /**
     * the ref to read at: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash.
     */
    #[Optional]
    public ?string $ref;

    /**
     * `new RepoRetrieveFileParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveFileParams::with(namespace: ..., path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveFileParams)->withNamespace(...)->withPath(...)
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
        string $path,
        ?string $ref = null
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['path'] = $path;

        null !== $ref && $self['ref'] = $ref;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * the path of the file in the commit's tree.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * the ref to read at: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash.
     */
    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
