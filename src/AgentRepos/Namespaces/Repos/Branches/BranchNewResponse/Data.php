<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchNewResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{hash: string, name: string}
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * 40-character lowercase hex hash the branch points at.
     */
    #[Required]
    public string $hash;

    /**
     * full ref name of the new branch, refs/heads/<name>.
     */
    #[Required]
    public string $name;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(hash: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withHash(...)->withName(...)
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
    public static function with(string $hash, string $name): self
    {
        $self = new self;

        $self['hash'] = $hash;
        $self['name'] = $name;

        return $self;
    }

    /**
     * 40-character lowercase hex hash the branch points at.
     */
    public function withHash(string $hash): self
    {
        $self = clone $this;
        $self['hash'] = $hash;

        return $self;
    }

    /**
     * full ref name of the new branch, refs/heads/<name>.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
