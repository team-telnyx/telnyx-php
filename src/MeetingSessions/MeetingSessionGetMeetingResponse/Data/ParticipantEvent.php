<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\ParticipantEvent\Type;

/**
 * A participant joining or leaving the meeting.
 *
 * @phpstan-type ParticipantEventShape = array{
 *   isHost: bool,
 *   name: string|null,
 *   occurredAt: \DateTimeInterface,
 *   participantID: string,
 *   relativeTs: float|null,
 *   type: Type|value-of<Type>,
 * }
 */
final class ParticipantEvent implements BaseModel
{
    /** @use SdkModel<ParticipantEventShape> */
    use SdkModel;

    /**
     * Host status at the time of the event.
     */
    #[Required('is_host')]
    public bool $isHost;

    /**
     * Display name at the time of the event.
     */
    #[Required]
    public ?string $name;

    /**
     * When the event happened.
     */
    #[Required('occurred_at')]
    public \DateTimeInterface $occurredAt;

    /**
     * Matches `participants[].id`.
     */
    #[Required('participant_id')]
    public string $participantID;

    /**
     * Seconds from meeting start, or null when unavailable.
     */
    #[Required('relative_ts')]
    public ?float $relativeTs;

    /**
     * Whether the participant joined or left.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new ParticipantEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ParticipantEvent::with(
     *   isHost: ...,
     *   name: ...,
     *   occurredAt: ...,
     *   participantID: ...,
     *   relativeTs: ...,
     *   type: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ParticipantEvent)
     *   ->withIsHost(...)
     *   ->withName(...)
     *   ->withOccurredAt(...)
     *   ->withParticipantID(...)
     *   ->withRelativeTs(...)
     *   ->withType(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(
        bool $isHost,
        ?string $name,
        \DateTimeInterface $occurredAt,
        string $participantID,
        ?float $relativeTs,
        Type|string $type,
    ): self {
        $self = new self;

        $self['isHost'] = $isHost;
        $self['name'] = $name;
        $self['occurredAt'] = $occurredAt;
        $self['participantID'] = $participantID;
        $self['relativeTs'] = $relativeTs;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Host status at the time of the event.
     */
    public function withIsHost(bool $isHost): self
    {
        $self = clone $this;
        $self['isHost'] = $isHost;

        return $self;
    }

    /**
     * Display name at the time of the event.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * When the event happened.
     */
    public function withOccurredAt(\DateTimeInterface $occurredAt): self
    {
        $self = clone $this;
        $self['occurredAt'] = $occurredAt;

        return $self;
    }

    /**
     * Matches `participants[].id`.
     */
    public function withParticipantID(string $participantID): self
    {
        $self = clone $this;
        $self['participantID'] = $participantID;

        return $self;
    }

    /**
     * Seconds from meeting start, or null when unavailable.
     */
    public function withRelativeTs(?float $relativeTs): self
    {
        $self = clone $this;
        $self['relativeTs'] = $relativeTs;

        return $self;
    }

    /**
     * Whether the participant joined or left.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
