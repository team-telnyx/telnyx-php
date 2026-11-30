<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionDeleteTranscriptResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   deleted: bool,
 *   meetingSessionID: string,
 *   segmentsDeleted: int,
 *   transcriptDeletedAt: \DateTimeInterface,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Always true: the session has no stored transcript after this call.
     */
    #[Required]
    public bool $deleted = true;

    /**
     * The account-scoped Meeting Session identifier.
     */
    #[Required('meeting_session_id')]
    public string $meetingSessionID;

    /**
     * Transcript segments removed by this call. 0 when the transcript was already deleted or the bot never joined.
     */
    #[Required('segments_deleted')]
    public int $segmentsDeleted;

    /**
     * When the transcript was deleted. A repeated call returns the original time.
     */
    #[Required('transcript_deleted_at')]
    public \DateTimeInterface $transcriptDeletedAt;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   meetingSessionID: ..., segmentsDeleted: ..., transcriptDeletedAt: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withMeetingSessionID(...)
     *   ->withSegmentsDeleted(...)
     *   ->withTranscriptDeletedAt(...)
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
    public static function with(
        string $meetingSessionID,
        int $segmentsDeleted,
        \DateTimeInterface $transcriptDeletedAt,
    ): self {
        $self = new self;

        $self['meetingSessionID'] = $meetingSessionID;
        $self['segmentsDeleted'] = $segmentsDeleted;
        $self['transcriptDeletedAt'] = $transcriptDeletedAt;

        return $self;
    }

    /**
     * Always true: the session has no stored transcript after this call.
     */
    public function withDeleted(bool $deleted): self
    {
        $self = clone $this;
        $self['deleted'] = $deleted;

        return $self;
    }

    /**
     * The account-scoped Meeting Session identifier.
     */
    public function withMeetingSessionID(string $meetingSessionID): self
    {
        $self = clone $this;
        $self['meetingSessionID'] = $meetingSessionID;

        return $self;
    }

    /**
     * Transcript segments removed by this call. 0 when the transcript was already deleted or the bot never joined.
     */
    public function withSegmentsDeleted(int $segmentsDeleted): self
    {
        $self = clone $this;
        $self['segmentsDeleted'] = $segmentsDeleted;

        return $self;
    }

    /**
     * When the transcript was deleted. A repeated call returns the original time.
     */
    public function withTranscriptDeletedAt(
        \DateTimeInterface $transcriptDeletedAt
    ): self {
        $self = clone $this;
        $self['transcriptDeletedAt'] = $transcriptDeletedAt;

        return $self;
    }
}
