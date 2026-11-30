<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DaysShape = array{days: int}
 */
final class Days implements BaseModel
{
    /** @use SdkModel<DaysShape> */
    use SdkModel;

    /**
     * Delete the recording this many days after the meeting session ends. Stored and returned as hours.
     */
    #[Required]
    public int $days;

    /**
     * `new Days()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Days::with(days: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Days)->withDays(...)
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
    public static function with(int $days): self
    {
        $self = new self;

        $self['days'] = $days;

        return $self;
    }

    /**
     * Delete the recording this many days after the meeting session ends. Stored and returned as hours.
     */
    public function withDays(int $days): self
    {
        $self = clone $this;
        $self['days'] = $days;

        return $self;
    }
}
