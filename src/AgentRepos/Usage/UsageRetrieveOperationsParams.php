<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Usage;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Returns how often each billable operation was counted for the request's organization, added up over a time range. The range defaults to the current calendar month so far, from to the first of the month at 00:00 UTC; to defaults to now. from and to are RFC 3339 times, a to before from or a range over 92 days is refused.
 *
 * @see Telnyx\Services\AgentRepos\UsageService::retrieveOperations()
 *
 * @phpstan-type UsageRetrieveOperationsParamsShape = array{
 *   from?: \DateTimeInterface|null, to?: \DateTimeInterface|null
 * }
 */
final class UsageRetrieveOperationsParams implements BaseModel
{
    /** @use SdkModel<UsageRetrieveOperationsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The start of the range, an RFC 3339 time. Defaults to the first day of the current month at 00:00 UTC.
     */
    #[Optional]
    public ?\DateTimeInterface $from;

    /**
     * The end of the range, an RFC 3339 time. Defaults to now.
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
     */
    public static function with(
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null
    ): self {
        $self = new self;

        null !== $from && $self['from'] = $from;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * The start of the range, an RFC 3339 time. Defaults to the first day of the current month at 00:00 UTC.
     */
    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The end of the range, an RFC 3339 time. Defaults to now.
     */
    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
