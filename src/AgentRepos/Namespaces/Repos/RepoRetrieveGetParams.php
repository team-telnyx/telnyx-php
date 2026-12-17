<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Answers one commit in the same git-native shape as a log item, plus tree.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveGet()
 *
 * @phpstan-type RepoRetrieveGetParamsShape = array{
 *   namespace: string, name: string
 * }
 */
final class RepoRetrieveGetParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveGetParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $name;

    /**
     * `new RepoRetrieveGetParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveGetParams::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveGetParams)->withNamespace(...)->withName(...)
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
