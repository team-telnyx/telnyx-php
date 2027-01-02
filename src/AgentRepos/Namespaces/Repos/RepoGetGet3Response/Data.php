<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetGet3Response;

use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGet3Response\Data\Type;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   hash?: string|null,
 *   mode?: string|null,
 *   name?: string|null,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * the 40 hex hash of the entry's object.
     */
    #[Optional]
    public ?string $hash;

    /**
     * the octal mode git shows, such as 100644 or 040000.
     */
    #[Optional]
    public ?string $mode;

    #[Optional]
    public ?string $name;

    /**
     * blob, tree, or commit for a submodule entry.
     *
     * @var value-of<Type>|null $type
     */
    #[Optional(enum: Type::class)]
    public ?string $type;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Type|value-of<Type>|null $type
     */
    public static function with(
        ?string $hash = null,
        ?string $mode = null,
        ?string $name = null,
        Type|string|null $type = null,
    ): self {
        $self = new self;

        null !== $hash && $self['hash'] = $hash;
        null !== $mode && $self['mode'] = $mode;
        null !== $name && $self['name'] = $name;
        null !== $type && $self['type'] = $type;

        return $self;
    }

    /**
     * the 40 hex hash of the entry's object.
     */
    public function withHash(string $hash): self
    {
        $self = clone $this;
        $self['hash'] = $hash;

        return $self;
    }

    /**
     * the octal mode git shows, such as 100644 or 040000.
     */
    public function withMode(string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * blob, tree, or commit for a submodule entry.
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
