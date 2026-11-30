<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Counts;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\ParticipantEvent;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Platform;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Status;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\TitleSource;

/**
 * Meeting title and timing for a session, with the participants seen in the meeting and their join and leave events. The transcript is not included.
 *
 * @phpstan-import-type CountsShape from \Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Counts
 * @phpstan-import-type ParticipantEventShape from \Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\ParticipantEvent
 * @phpstan-import-type ParticipantShape from \Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant
 *
 * @phpstan-type DataShape = array{
 *   counts: Counts|CountsShape,
 *   endedAt: \DateTimeInterface|null,
 *   joinedAt: \DateTimeInterface|null,
 *   meetingURL: string,
 *   participantEvents: list<ParticipantEvent|ParticipantEventShape>,
 *   participants: list<Participant|ParticipantShape>,
 *   platform: Platform|value-of<Platform>,
 *   sessionID: string,
 *   status: Status|value-of<Status>,
 *   title: string|null,
 *   titleSource: null|TitleSource|value-of<TitleSource>,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    #[Required]
    public Counts $counts;

    /**
     * Timestamp when the session ended, or null if ongoing.
     */
    #[Required('ended_at')]
    public ?\DateTimeInterface $endedAt;

    /**
     * Timestamp when the session first became `active`, or null if it never became active. This remains positive admission evidence after terminal transitions.
     */
    #[Required('joined_at')]
    public ?\DateTimeInterface $joinedAt;

    /**
     * The meeting URL the bot joins.
     */
    #[Required('meeting_url')]
    public string $meetingURL;

    /**
     * Join and leave events in the order they happened. Speech and chat events are not included; read them from the events operation.
     *
     * @var list<ParticipantEvent> $participantEvents
     */
    #[Required('participant_events', list: ParticipantEvent::class)]
    public array $participantEvents;

    /**
     * One entry per participant ID.
     *
     * @var list<Participant> $participants
     */
    #[Required(list: Participant::class)]
    public array $participants;

    /**
     * Detected meeting platform.
     *
     * @var value-of<Platform> $platform
     */
    #[Required(enum: Platform::class)]
    public string $platform;

    /**
     * The meeting session this data belongs to.
     */
    #[Required('session_id')]
    public string $sessionID;

    /**
     * Session lifecycle status, as on the retrieve operation.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Meeting title, or null when none is known. A title read from the meeting is stored shortly after the bot joins, so it can be null on earlier reads.
     */
    #[Required]
    public ?string $title;

    /**
     * Where `title` came from. `calendar` is the title of the calendar event the session was scheduled from. `meeting` is the title the meeting showed the bot after it joined, which can be a generic platform title. Null when `title` is null.
     *
     * @var value-of<TitleSource>|null $titleSource
     */
    #[Required('title_source', enum: TitleSource::class)]
    public ?string $titleSource;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   counts: ...,
     *   endedAt: ...,
     *   joinedAt: ...,
     *   meetingURL: ...,
     *   participantEvents: ...,
     *   participants: ...,
     *   platform: ...,
     *   sessionID: ...,
     *   status: ...,
     *   title: ...,
     *   titleSource: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withCounts(...)
     *   ->withEndedAt(...)
     *   ->withJoinedAt(...)
     *   ->withMeetingURL(...)
     *   ->withParticipantEvents(...)
     *   ->withParticipants(...)
     *   ->withPlatform(...)
     *   ->withSessionID(...)
     *   ->withStatus(...)
     *   ->withTitle(...)
     *   ->withTitleSource(...)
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
     * @param Counts|CountsShape $counts
     * @param list<ParticipantEvent|ParticipantEventShape> $participantEvents
     * @param list<Participant|ParticipantShape> $participants
     * @param Platform|value-of<Platform> $platform
     * @param Status|value-of<Status> $status
     * @param TitleSource|value-of<TitleSource>|null $titleSource
     */
    public static function with(
        Counts|array $counts,
        ?\DateTimeInterface $endedAt,
        ?\DateTimeInterface $joinedAt,
        string $meetingURL,
        array $participantEvents,
        array $participants,
        Platform|string $platform,
        string $sessionID,
        Status|string $status,
        ?string $title,
        TitleSource|string|null $titleSource,
    ): self {
        $self = new self;

        $self['counts'] = $counts;
        $self['endedAt'] = $endedAt;
        $self['joinedAt'] = $joinedAt;
        $self['meetingURL'] = $meetingURL;
        $self['participantEvents'] = $participantEvents;
        $self['participants'] = $participants;
        $self['platform'] = $platform;
        $self['sessionID'] = $sessionID;
        $self['status'] = $status;
        $self['title'] = $title;
        $self['titleSource'] = $titleSource;

        return $self;
    }

    /**
     * @param Counts|CountsShape $counts
     */
    public function withCounts(Counts|array $counts): self
    {
        $self = clone $this;
        $self['counts'] = $counts;

        return $self;
    }

    /**
     * Timestamp when the session ended, or null if ongoing.
     */
    public function withEndedAt(?\DateTimeInterface $endedAt): self
    {
        $self = clone $this;
        $self['endedAt'] = $endedAt;

        return $self;
    }

    /**
     * Timestamp when the session first became `active`, or null if it never became active. This remains positive admission evidence after terminal transitions.
     */
    public function withJoinedAt(?\DateTimeInterface $joinedAt): self
    {
        $self = clone $this;
        $self['joinedAt'] = $joinedAt;

        return $self;
    }

    /**
     * The meeting URL the bot joins.
     */
    public function withMeetingURL(string $meetingURL): self
    {
        $self = clone $this;
        $self['meetingURL'] = $meetingURL;

        return $self;
    }

    /**
     * Join and leave events in the order they happened. Speech and chat events are not included; read them from the events operation.
     *
     * @param list<ParticipantEvent|ParticipantEventShape> $participantEvents
     */
    public function withParticipantEvents(array $participantEvents): self
    {
        $self = clone $this;
        $self['participantEvents'] = $participantEvents;

        return $self;
    }

    /**
     * One entry per participant ID.
     *
     * @param list<Participant|ParticipantShape> $participants
     */
    public function withParticipants(array $participants): self
    {
        $self = clone $this;
        $self['participants'] = $participants;

        return $self;
    }

    /**
     * Detected meeting platform.
     *
     * @param Platform|value-of<Platform> $platform
     */
    public function withPlatform(Platform|string $platform): self
    {
        $self = clone $this;
        $self['platform'] = $platform;

        return $self;
    }

    /**
     * The meeting session this data belongs to.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * Session lifecycle status, as on the retrieve operation.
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
     * Meeting title, or null when none is known. A title read from the meeting is stored shortly after the bot joins, so it can be null on earlier reads.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Where `title` came from. `calendar` is the title of the calendar event the session was scheduled from. `meeting` is the title the meeting showed the bot after it joined, which can be a generic platform title. Null when `title` is null.
     *
     * @param TitleSource|value-of<TitleSource>|null $titleSource
     */
    public function withTitleSource(TitleSource|string|null $titleSource): self
    {
        $self = clone $this;
        $self['titleSource'] = $titleSource;

        return $self;
    }
}
