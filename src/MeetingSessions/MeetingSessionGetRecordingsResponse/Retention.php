<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetRecordingsResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionGetRecordingsResponse\Retention\Status;

/**
 * Automatic deletion state. Present only for sessions created with recording_retention.
 *
 * @phpstan-type RetentionShape = array{
 *   deleteAfter: \DateTimeInterface|null,
 *   deletedAt: \DateTimeInterface|null,
 *   status: Status|value-of<Status>,
 *   failureReason?: string|null,
 * }
 */
final class Retention implements BaseModel
{
    /** @use SdkModel<RetentionShape> */
    use SdkModel;

    /**
     * When the recording becomes due for deletion. Null for an hours policy until the session has ended.
     */
    #[Required('delete_after')]
    public ?\DateTimeInterface $deleteAfter;

    /**
     * When the recording was deleted, or null.
     */
    #[Required('deleted_at')]
    public ?\DateTimeInterface $deletedAt;

    /**
     * scheduled: deletion is pending. deleted: the recording was deleted, or was already gone. skipped: the session produced no recording. failed: deletion was abandoned after retries; see failure_reason.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Why deletion was abandoned. Present when status is failed. Uses the same values as the recording.deletion_failed event.
     */
    #[Optional('failure_reason')]
    public ?string $failureReason;

    /**
     * `new Retention()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Retention::with(deleteAfter: ..., deletedAt: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Retention)->withDeleteAfter(...)->withDeletedAt(...)->withStatus(...)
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
     *
     * @param Status|value-of<Status> $status
     */
    public static function with(
        ?\DateTimeInterface $deleteAfter,
        ?\DateTimeInterface $deletedAt,
        Status|string $status,
        ?string $failureReason = null,
    ): self {
        $self = new self;

        $self['deleteAfter'] = $deleteAfter;
        $self['deletedAt'] = $deletedAt;
        $self['status'] = $status;

        null !== $failureReason && $self['failureReason'] = $failureReason;

        return $self;
    }

    /**
     * When the recording becomes due for deletion. Null for an hours policy until the session has ended.
     */
    public function withDeleteAfter(?\DateTimeInterface $deleteAfter): self
    {
        $self = clone $this;
        $self['deleteAfter'] = $deleteAfter;

        return $self;
    }

    /**
     * When the recording was deleted, or null.
     */
    public function withDeletedAt(?\DateTimeInterface $deletedAt): self
    {
        $self = clone $this;
        $self['deletedAt'] = $deletedAt;

        return $self;
    }

    /**
     * scheduled: deletion is pending. deleted: the recording was deleted, or was already gone. skipped: the session produced no recording. failed: deletion was abandoned after retries; see failure_reason.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Why deletion was abandoned. Present when status is failed. Uses the same values as the recording.deletion_failed event.
     */
    public function withFailureReason(string $failureReason): self
    {
        $self = clone $this;
        $self['failureReason'] = $failureReason;

        return $self;
    }
}
