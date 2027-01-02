<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\Branches;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Removes refs/heads/<branch> from the repository. The default branch cannot be deleted. A branch name may contain slashes.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\Repos\BranchesService::delete()
 *
 * @phpstan-type BranchDeleteParamsShape = array{namespace: string, name: string}
 */
final class BranchDeleteParams implements BaseModel
{
    /** @use SdkModel<BranchDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $name;

    /**
     * `new BranchDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BranchDeleteParams::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BranchDeleteParams)->withNamespace(...)->withName(...)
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
