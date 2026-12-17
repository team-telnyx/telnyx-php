<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{branch: string, hash: string, parent: string}
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * the branch the commit went on, as the body named it.
     */
    #[Required]
    public string $branch;

    /**
     * 40-character lowercase hex hash of the new commit.
     */
    #[Required]
    public string $hash;

    /**
     * 40-character lowercase hex hash of the parent commit; empty when the branch did not exist and was created.
     */
    #[Required]
    public string $parent;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(branch: ..., hash: ..., parent: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withBranch(...)->withHash(...)->withParent(...)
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
        string $branch,
        string $hash,
        string $parent
    ): self {
        $self = new self;

        $self['branch'] = $branch;
        $self['hash'] = $hash;
        $self['parent'] = $parent;

        return $self;
    }

    /**
     * the branch the commit went on, as the body named it.
     */
    public function withBranch(string $branch): self
    {
        $self = clone $this;
        $self['branch'] = $branch;

        return $self;
    }

    /**
     * 40-character lowercase hex hash of the new commit.
     */
    public function withHash(string $hash): self
    {
        $self = clone $this;
        $self['hash'] = $hash;

        return $self;
    }

    /**
     * 40-character lowercase hex hash of the parent commit; empty when the branch did not exist and was created.
     */
    public function withParent(string $parent): self
    {
        $self = clone $this;
        $self['parent'] = $parent;

        return $self;
    }
}
