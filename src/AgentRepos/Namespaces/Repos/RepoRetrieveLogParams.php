<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Walks the first-parent chain from the commit the ref resolves to. An empty ref is HEAD; a ref that does not resolve yields an empty log rather than an error.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveLog()
 *
 * @phpstan-type RepoRetrieveLogParamsShape = array{
 *   namespace: string, limit?: int|null, offset?: int|null, ref?: string|null
 * }
 */
final class RepoRetrieveLogParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveLogParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * how many commits to return, from 1 to 1000.
     */
    #[Optional]
    public ?int $limit;

    /**
     * how many commits of the chain to skip before the first entry.
     */
    #[Optional]
    public ?int $offset;

    /**
     * the ref to walk: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash.
     */
    #[Optional]
    public ?string $ref;

    /**
     * `new RepoRetrieveLogParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveLogParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveLogParams)->withNamespace(...)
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
        ?int $limit = null,
        ?int $offset = null,
        ?string $ref = null
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;

        null !== $limit && $self['limit'] = $limit;
        null !== $offset && $self['offset'] = $offset;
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
     * how many commits to return, from 1 to 1000.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * how many commits of the chain to skip before the first entry.
     */
    public function withOffset(int $offset): self
    {
        $self = clone $this;
        $self['offset'] = $offset;

        return $self;
    }

    /**
     * the ref to walk: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash.
     */
    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
