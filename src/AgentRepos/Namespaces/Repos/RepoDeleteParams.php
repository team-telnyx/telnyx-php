<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deletes the repository's manifest. Object files no manifest names are removed later by the sweep.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::delete()
 *
 * @phpstan-type RepoDeleteParamsShape = array{namespace: string}
 */
final class RepoDeleteParams implements BaseModel
{
    /** @use SdkModel<RepoDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new RepoDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoDeleteParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoDeleteParams)->withNamespace(...)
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
    public static function with(string $namespace): self
    {
        $self = new self;

        $self['namespace'] = $namespace;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }
}
