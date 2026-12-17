<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Usage\UsageGetOperationsResponse;

use Telnyx\AgentRepos\Usage\UsageGetOperationsResponse\Data\Operations;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type OperationsShape from \Telnyx\AgentRepos\Usage\UsageGetOperationsResponse\Data\Operations
 *
 * @phpstan-type DataShape = array{
 *   from?: \DateTimeInterface|null,
 *   operations?: null|Operations|OperationsShape,
 *   to?: \DateTimeInterface|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The start of the range that was answered, as the query asked or as the default filled it in.
     */
    #[Optional]
    public ?\DateTimeInterface $from;

    /**
     * One count per billable operation kind.
     */
    #[Optional]
    public ?Operations $operations;

    /**
     * The end of the range that was answered.
     */
    #[Optional]
    public ?\DateTimeInterface $to;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Operations|OperationsShape|null $operations
     */
    public static function with(
        ?\DateTimeInterface $from = null,
        Operations|array|null $operations = null,
        ?\DateTimeInterface $to = null,
    ): self {
        $self = new self;

        null !== $from && $self['from'] = $from;
        null !== $operations && $self['operations'] = $operations;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * The start of the range that was answered, as the query asked or as the default filled it in.
     */
    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * One count per billable operation kind.
     *
     * @param Operations|OperationsShape $operations
     */
    public function withOperations(Operations|array $operations): self
    {
        $self = clone $this;
        $self['operations'] = $operations;

        return $self;
    }

    /**
     * The end of the range that was answered.
     */
    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
