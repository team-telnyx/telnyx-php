<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Serves the bytes of the file at path in the tree of ref. The Content-Type comes from the path's extension, falling back to sniffing; HTML, SVG and JavaScript are never served as such but as text/plain; charset=utf-8.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveRaw()
 *
 * @phpstan-type RepoRetrieveRawParamsShape = array{
 *   namespace: string, ref: string, path: string
 * }
 */
final class RepoRetrieveRawParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveRawParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $ref;

    #[Required]
    public string $path;

    /**
     * `new RepoRetrieveRawParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveRawParams::with(namespace: ..., ref: ..., path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveRawParams)->withNamespace(...)->withRef(...)->withPath(...)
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
        string $ref,
        string $path
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['ref'] = $ref;
        $self['path'] = $path;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }

    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }
}
