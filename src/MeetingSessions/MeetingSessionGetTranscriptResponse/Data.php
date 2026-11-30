<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetTranscriptResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type DataShape = array{
 *   confidence: float|null,
 *   occurredAt: \DateTimeInterface,
 *   relativeTs: float|null,
 *   seq: int,
 *   speakerLabel: string|null,
 *   text: string,
 *   participantID?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    #[Required]
    public ?float $confidence;

    #[Required('occurred_at')]
    public \DateTimeInterface $occurredAt;

    #[Required('relative_ts')]
    public ?float $relativeTs;

    /**
     * Monotonic transcript append cursor. This is separate from the event-history cursor and does not establish conversational turn order.
     */
    #[Required]
    public int $seq;

    /**
     * Recorded participant or bot label, or null when unavailable. Labels are attribution, not verified identity. Segments from concurrent speakers can finalize in a different order from the conversation.
     */
    #[Required('speaker_label')]
    public ?string $speakerLabel;

    #[Required]
    public string $text;

    /**
     * ID of the participant who spoke. Matches `participants[].id` on the meeting details operation. Null when the speaker is unknown, for the bot's own speech, and for segments stored before this field was introduced.
     */
    #[Optional('participant_id', nullable: true)]
    public ?string $participantID;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   confidence: ...,
     *   occurredAt: ...,
     *   relativeTs: ...,
     *   seq: ...,
     *   speakerLabel: ...,
     *   text: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withConfidence(...)
     *   ->withOccurredAt(...)
     *   ->withRelativeTs(...)
     *   ->withSeq(...)
     *   ->withSpeakerLabel(...)
     *   ->withText(...)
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
        ?float $confidence,
        \DateTimeInterface $occurredAt,
        ?float $relativeTs,
        int $seq,
        ?string $speakerLabel,
        string $text,
        string|Omitted|null $participantID = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['confidence'] = $confidence;
        $self['occurredAt'] = $occurredAt;
        $self['relativeTs'] = $relativeTs;
        $self['seq'] = $seq;
        $self['speakerLabel'] = $speakerLabel;
        $self['text'] = $text;

        Omitted::VALUE !== $participantID && $self['participantID'] = $participantID;

        return $self;
    }

    public function withConfidence(?float $confidence): self
    {
        $self = clone $this;
        $self['confidence'] = $confidence;

        return $self;
    }

    public function withOccurredAt(\DateTimeInterface $occurredAt): self
    {
        $self = clone $this;
        $self['occurredAt'] = $occurredAt;

        return $self;
    }

    public function withRelativeTs(?float $relativeTs): self
    {
        $self = clone $this;
        $self['relativeTs'] = $relativeTs;

        return $self;
    }

    /**
     * Monotonic transcript append cursor. This is separate from the event-history cursor and does not establish conversational turn order.
     */
    public function withSeq(int $seq): self
    {
        $self = clone $this;
        $self['seq'] = $seq;

        return $self;
    }

    /**
     * Recorded participant or bot label, or null when unavailable. Labels are attribution, not verified identity. Segments from concurrent speakers can finalize in a different order from the conversation.
     */
    public function withSpeakerLabel(?string $speakerLabel): self
    {
        $self = clone $this;
        $self['speakerLabel'] = $speakerLabel;

        return $self;
    }

    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * ID of the participant who spoke. Matches `participants[].id` on the meeting details operation. Null when the speaker is unknown, for the bot's own speech, and for segments stored before this field was introduced.
     */
    public function withParticipantID(?string $participantID): self
    {
        $self = clone $this;
        $self['participantID'] = $participantID;

        return $self;
    }
}
