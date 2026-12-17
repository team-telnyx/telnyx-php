<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\Branches;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Creates one branch, refs/heads/<name>, pointing at the commit the body's from names: a ref or a 40-hex hash; empty means HEAD, the default branch.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\Repos\BranchesService::create()
 *
 * @phpstan-type BranchCreateParamsShape = array{
 *   namespace: string, name: string, from?: string|null
 * }
 */
final class BranchCreateParams implements BaseModel
{
    /** @use SdkModel<BranchCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * the new branch's name, without the refs/heads/ prefix; no empty name, no "..", no space or ~^:?*[, no backslash, no leading or trailing slash, no .lock suffix.
     */
    #[Required]
    public string $name;

    /**
     * a ref or 40-character hex hash the branch starts at; empty or omitted means HEAD.
     */
    #[Optional]
    public ?string $from;

    /**
     * `new BranchCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BranchCreateParams::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BranchCreateParams)->withNamespace(...)->withName(...)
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
        ?string $from = null
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['name'] = $name;

        null !== $from && $self['from'] = $from;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * the new branch's name, without the refs/heads/ prefix; no empty name, no "..", no space or ~^:?*[, no backslash, no leading or trailing slash, no .lock suffix.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * a ref or 40-character hex hash the branch starts at; empty or omitted means HEAD.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }
}
