<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DeleteAtShape = array{deleteAt: \DateTimeInterface}
 */
final class DeleteAt implements BaseModel
{
    /** @use SdkModel<DeleteAtShape> */
    use SdkModel;

    /**
     * Delete the recording at this instant (RFC 3339 with an offset). Must be at least one hour after the meeting starts (join_at, or the time of the request) and at most 365 days after it.
     */
    #[Required('delete_at')]
    public \DateTimeInterface $deleteAt;

    /**
     * `new DeleteAt()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeleteAt::with(deleteAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeleteAt)->withDeleteAt(...)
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
    public static function with(\DateTimeInterface $deleteAt): self
    {
        $self = new self;

        $self['deleteAt'] = $deleteAt;

        return $self;
    }

    /**
     * Delete the recording at this instant (RFC 3339 with an offset). Must be at least one hour after the meeting starts (join_at, or the time of the request) and at most 365 days after it.
     */
    public function withDeleteAt(\DateTimeInterface $deleteAt): self
    {
        $self = clone $this;
        $self['deleteAt'] = $deleteAt;

        return $self;
    }
}
