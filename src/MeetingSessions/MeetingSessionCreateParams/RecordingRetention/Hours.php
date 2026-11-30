<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type HoursShape = array{hours: int}
 */
final class Hours implements BaseModel
{
    /** @use SdkModel<HoursShape> */
    use SdkModel;

    /**
     * Delete the recording this many hours after the meeting session ends.
     */
    #[Required]
    public int $hours;

    /**
     * `new Hours()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Hours::with(hours: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Hours)->withHours(...)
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
    public static function with(int $hours): self
    {
        $self = new self;

        $self['hours'] = $hours;

        return $self;
    }

    /**
     * Delete the recording this many hours after the meeting session ends.
     */
    public function withHours(int $hours): self
    {
        $self = clone $this;
        $self['hours'] = $hours;

        return $self;
    }
}
