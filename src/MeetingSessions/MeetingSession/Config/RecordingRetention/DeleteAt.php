<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSession\Config\RecordingRetention;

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
     * Instant at which the recording is deleted.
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
     * Instant at which the recording is deleted.
     */
    public function withDeleteAt(\DateTimeInterface $deleteAt): self
    {
        $self = clone $this;
        $self['deleteAt'] = $deleteAt;

        return $self;
    }
}
