<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetRefsResponse;

use Telnyx\AgentRepos\Namespaces\Repos\RepoGetRefsResponse\Data\Type;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   hash: string, name: string, target: string, type: Type|value-of<Type>
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * 40-character lowercase hex commit hash; empty for a symbolic ref other than HEAD.
     */
    #[Required]
    public string $hash;

    /**
     * full ref name, for example refs/heads/main or HEAD.
     */
    #[Required]
    public string $name;

    /**
     * ref name HEAD points at when HEAD is symbolic, for example refs/heads/main; empty otherwise.
     */
    #[Required]
    public string $target;

    /**
     * branch for refs/heads/*, tag for refs/tags/*, head for the leading HEAD item, other otherwise.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(hash: ..., name: ..., target: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withHash(...)->withName(...)->withTarget(...)->withType(...)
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
     *
     * @param Type|value-of<Type> $type
     */
    public static function with(
        string $hash,
        string $name,
        string $target,
        Type|string $type
    ): self {
        $self = new self;

        $self['hash'] = $hash;
        $self['name'] = $name;
        $self['target'] = $target;
        $self['type'] = $type;

        return $self;
    }

    /**
     * 40-character lowercase hex commit hash; empty for a symbolic ref other than HEAD.
     */
    public function withHash(string $hash): self
    {
        $self = clone $this;
        $self['hash'] = $hash;

        return $self;
    }

    /**
     * full ref name, for example refs/heads/main or HEAD.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * ref name HEAD points at when HEAD is symbolic, for example refs/heads/main; empty otherwise.
     */
    public function withTarget(string $target): self
    {
        $self = clone $this;
        $self['target'] = $target;

        return $self;
    }

    /**
     * branch for refs/heads/*, tag for refs/tags/*, head for the leading HEAD item, other otherwise.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
