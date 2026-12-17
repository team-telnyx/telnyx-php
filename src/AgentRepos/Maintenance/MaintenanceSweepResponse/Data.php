<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Maintenance\MaintenanceSweepResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   candidates?: int|null, deleted?: int|null, referenced?: int|null
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * How many object files no manifest names.
     */
    #[Optional]
    public ?int $candidates;

    /**
     * How many candidate object files were old enough to be removed.
     */
    #[Optional]
    public ?int $deleted;

    /**
     * How many object files some manifest of the organization names.
     */
    #[Optional]
    public ?int $referenced;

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
        ?int $candidates = null,
        ?int $deleted = null,
        ?int $referenced = null
    ): self {
        $self = new self;

        null !== $candidates && $self['candidates'] = $candidates;
        null !== $deleted && $self['deleted'] = $deleted;
        null !== $referenced && $self['referenced'] = $referenced;

        return $self;
    }

    /**
     * How many object files no manifest names.
     */
    public function withCandidates(int $candidates): self
    {
        $self = clone $this;
        $self['candidates'] = $candidates;

        return $self;
    }

    /**
     * How many candidate object files were old enough to be removed.
     */
    public function withDeleted(int $deleted): self
    {
        $self = clone $this;
        $self['deleted'] = $deleted;

        return $self;
    }

    /**
     * How many object files some manifest of the organization names.
     */
    public function withReferenced(int $referenced): self
    {
        $self = clone $this;
        $self['referenced'] = $referenced;

        return $self;
    }
}
