<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant\Status;

/**
 * One participant connection seen in the meeting. The bot itself is not listed.
 *
 * @phpstan-type ParticipantShape = array{
 *   id: string,
 *   email: string|null,
 *   firstJoinedAt: \DateTimeInterface|null,
 *   isHost: bool,
 *   lastLeftAt: \DateTimeInterface|null,
 *   name: string|null,
 *   status: \Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant\Status|value-of<\Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant\Status>,
 *   talkTimeSeconds: int,
 * }
 */
final class Participant implements BaseModel
{
    /** @use SdkModel<ParticipantShape> */
    use SdkModel;

    /**
     * The meeting platform's ID for this participant connection. Stable while the participant stays connected; a participant who leaves and rejoins can receive a new ID and then appears as a second entry. The same value is used as `participant_id` on participant events and transcript segments.
     */
    #[Required]
    public string $id;

    /**
     * Email of the calendar invitee whose display name matches this participant. Filled only for a session scheduled from a connected calendar, when the name matches exactly one invitee or the organizer, and only for the user who owns that calendar connection. Otherwise null. The match is by display name and is not verified by the meeting platform.
     */
    #[Required]
    public ?string $email;

    /**
     * When the participant was first seen joining. Null when the join was not observed and the participant was only seen speaking or chatting.
     */
    #[Required('first_joined_at')]
    public ?\DateTimeInterface $firstJoinedAt;

    /**
     * Whether the participant was a host, using the most recent value seen.
     */
    #[Required('is_host')]
    public bool $isHost;

    /**
     * When the participant was last seen leaving. Null when no leave was observed, which is always the case for `present_at_end`.
     */
    #[Required('last_left_at')]
    public ?\DateTimeInterface $lastLeftAt;

    /**
     * Display name shown in the meeting, using the most recent value seen. Not a verified identity.
     */
    #[Required]
    public ?string $name;

    /**
     * `present`: the session is live and the participant is in the meeting. `left`: a leave was observed. `present_at_end`: the session ended while the participant was still in the meeting, so no leave was observed.
     *
     * @var value-of<Status> $status
     */
    #[Required(
        enum: Status::class,
    )]
    public string $status;

    /**
     * Approximate total speaking time, from speech start and stop detection.
     */
    #[Required('talk_time_seconds')]
    public int $talkTimeSeconds;

    /**
     * `new Participant()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Participant::with(
     *   id: ...,
     *   email: ...,
     *   firstJoinedAt: ...,
     *   isHost: ...,
     *   lastLeftAt: ...,
     *   name: ...,
     *   status: ...,
     *   talkTimeSeconds: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Participant)
     *   ->withID(...)
     *   ->withEmail(...)
     *   ->withFirstJoinedAt(...)
     *   ->withIsHost(...)
     *   ->withLastLeftAt(...)
     *   ->withName(...)
     *   ->withStatus(...)
     *   ->withTalkTimeSeconds(...)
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
        string $id,
        ?string $email,
        ?\DateTimeInterface $firstJoinedAt,
        bool $isHost,
        ?\DateTimeInterface $lastLeftAt,
        ?string $name,
        Status|string $status,
        int $talkTimeSeconds,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['email'] = $email;
        $self['firstJoinedAt'] = $firstJoinedAt;
        $self['isHost'] = $isHost;
        $self['lastLeftAt'] = $lastLeftAt;
        $self['name'] = $name;
        $self['status'] = $status;
        $self['talkTimeSeconds'] = $talkTimeSeconds;

        return $self;
    }

    /**
     * The meeting platform's ID for this participant connection. Stable while the participant stays connected; a participant who leaves and rejoins can receive a new ID and then appears as a second entry. The same value is used as `participant_id` on participant events and transcript segments.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Email of the calendar invitee whose display name matches this participant. Filled only for a session scheduled from a connected calendar, when the name matches exactly one invitee or the organizer, and only for the user who owns that calendar connection. Otherwise null. The match is by display name and is not verified by the meeting platform.
     */
    public function withEmail(?string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * When the participant was first seen joining. Null when the join was not observed and the participant was only seen speaking or chatting.
     */
    public function withFirstJoinedAt(?\DateTimeInterface $firstJoinedAt): self
    {
        $self = clone $this;
        $self['firstJoinedAt'] = $firstJoinedAt;

        return $self;
    }

    /**
     * Whether the participant was a host, using the most recent value seen.
     */
    public function withIsHost(bool $isHost): self
    {
        $self = clone $this;
        $self['isHost'] = $isHost;

        return $self;
    }

    /**
     * When the participant was last seen leaving. Null when no leave was observed, which is always the case for `present_at_end`.
     */
    public function withLastLeftAt(?\DateTimeInterface $lastLeftAt): self
    {
        $self = clone $this;
        $self['lastLeftAt'] = $lastLeftAt;

        return $self;
    }

    /**
     * Display name shown in the meeting, using the most recent value seen. Not a verified identity.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * `present`: the session is live and the participant is in the meeting. `left`: a leave was observed. `present_at_end`: the session ended while the participant was still in the meeting, so no leave was observed.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(
        Status|string $status,
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Approximate total speaking time, from speech start and stop detection.
     */
    public function withTalkTimeSeconds(int $talkTimeSeconds): self
    {
        $self = clone $this;
        $self['talkTimeSeconds'] = $talkTimeSeconds;

        return $self;
    }
}
