<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Usage\UsageGetOperationsResponse\Data;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One count per billable operation kind.
 *
 * @phpstan-type OperationsShape = array{
 *   token?: int|null,
 *   clone?: int|null,
 *   create?: int|null,
 *   delete?: int|null,
 *   fetch?: int|null,
 *   fork?: int|null,
 *   import?: int|null,
 *   push?: int|null,
 *   read?: int|null,
 * }
 */
final class Operations implements BaseModel
{
    /** @use SdkModel<OperationsShape> */
    use SdkModel;

    /**
     * How often a token operation was counted in the range.
     */
    #[Optional]
    public ?int $token;

    /**
     * How often a repository was cloned in the range.
     */
    #[Optional]
    public ?int $clone;

    /**
     * How often a repository was created in the range.
     */
    #[Optional]
    public ?int $create;

    /**
     * How often a repository was deleted in the range.
     */
    #[Optional]
    public ?int $delete;

    /**
     * How often objects were fetched in the range.
     */
    #[Optional]
    public ?int $fetch;

    /**
     * How often a repository was forked in the range.
     */
    #[Optional]
    public ?int $fork;

    /**
     * How often an import ran in the range.
     */
    #[Optional]
    public ?int $import;

    /**
     * How often a pack was pushed in the range.
     */
    #[Optional]
    public ?int $push;

    /**
     * How often an object was read in the range.
     */
    #[Optional]
    public ?int $read;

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
        ?int $token = null,
        ?int $clone = null,
        ?int $create = null,
        ?int $delete = null,
        ?int $fetch = null,
        ?int $fork = null,
        ?int $import = null,
        ?int $push = null,
        ?int $read = null,
    ): self {
        $self = new self;

        null !== $token && $self['token'] = $token;
        null !== $clone && $self['clone'] = $clone;
        null !== $create && $self['create'] = $create;
        null !== $delete && $self['delete'] = $delete;
        null !== $fetch && $self['fetch'] = $fetch;
        null !== $fork && $self['fork'] = $fork;
        null !== $import && $self['import'] = $import;
        null !== $push && $self['push'] = $push;
        null !== $read && $self['read'] = $read;

        return $self;
    }

    /**
     * How often a token operation was counted in the range.
     */
    public function withToken(int $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }

    /**
     * How often a repository was cloned in the range.
     */
    public function withClone(int $clone): self
    {
        $self = clone $this;
        $self['clone'] = $clone;

        return $self;
    }

    /**
     * How often a repository was created in the range.
     */
    public function withCreate(int $create): self
    {
        $self = clone $this;
        $self['create'] = $create;

        return $self;
    }

    /**
     * How often a repository was deleted in the range.
     */
    public function withDelete(int $delete): self
    {
        $self = clone $this;
        $self['delete'] = $delete;

        return $self;
    }

    /**
     * How often objects were fetched in the range.
     */
    public function withFetch(int $fetch): self
    {
        $self = clone $this;
        $self['fetch'] = $fetch;

        return $self;
    }

    /**
     * How often a repository was forked in the range.
     */
    public function withFork(int $fork): self
    {
        $self = clone $this;
        $self['fork'] = $fork;

        return $self;
    }

    /**
     * How often an import ran in the range.
     */
    public function withImport(int $import): self
    {
        $self = clone $this;
        $self['import'] = $import;

        return $self;
    }

    /**
     * How often a pack was pushed in the range.
     */
    public function withPush(int $push): self
    {
        $self = clone $this;
        $self['push'] = $push;

        return $self;
    }

    /**
     * How often an object was read in the range.
     */
    public function withRead(int $read): self
    {
        $self = clone $this;
        $self['read'] = $read;

        return $self;
    }
}
