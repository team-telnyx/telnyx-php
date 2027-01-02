<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Answers the immediate entries of the tree that hash names, sorted by name; entries of subtrees are not included.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveGet3()
 *
 * @phpstan-type RepoRetrieveGet3ParamsShape = array{
 *   namespace: string, name: string
 * }
 */
final class RepoRetrieveGet3Params implements BaseModel
{
    /** @use SdkModel<RepoRetrieveGet3ParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $name;

    /**
     * `new RepoRetrieveGet3Params()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveGet3Params::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveGet3Params)->withNamespace(...)->withName(...)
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
    public static function with(string $namespace, string $name): self
    {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['name'] = $name;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
