<?php

declare(strict_types=1);

namespace Telnyx\UsageReports\UsageReportGetSummaryResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The time range the summary covers, widened to whole UTC hours.
 *
 * @phpstan-type MetaShape = array{endTime?: string|null, startTime?: string|null}
 */
final class Meta implements BaseModel
{
    /** @use SdkModel<MetaShape> */
    use SdkModel;

    /**
     * End of the range counted (exclusive). UTC, YYYY-MM-DDThh:mm:ss.fffZ.
     */
    #[Optional('end_time')]
    public ?string $endTime;

    /**
     * Start of the range counted (inclusive). UTC, YYYY-MM-DDThh:mm:ss.fffZ.
     */
    #[Optional('start_time')]
    public ?string $startTime;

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
        ?string $endTime = null,
        ?string $startTime = null
    ): self {
        $self = new self;

        null !== $endTime && $self['endTime'] = $endTime;
        null !== $startTime && $self['startTime'] = $startTime;

        return $self;
    }

    /**
     * End of the range counted (exclusive). UTC, YYYY-MM-DDThh:mm:ss.fffZ.
     */
    public function withEndTime(string $endTime): self
    {
        $self = clone $this;
        $self['endTime'] = $endTime;

        return $self;
    }

    /**
     * Start of the range counted (inclusive). UTC, YYYY-MM-DDThh:mm:ss.fffZ.
     */
    public function withStartTime(string $startTime): self
    {
        $self = clone $this;
        $self['startTime'] = $startTime;

        return $self;
    }
}
