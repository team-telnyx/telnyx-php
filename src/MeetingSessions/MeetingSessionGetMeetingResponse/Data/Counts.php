<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type CountsShape = array{
 *   chatMessages: int, participants: int, peak: int, present: int, truncated: bool
 * }
 */
final class Counts implements BaseModel
{
    /** @use SdkModel<CountsShape> */
    use SdkModel;

    /**
     * Chat messages posted by participants.
     */
    #[Required('chat_messages')]
    public int $chatMessages;

    /**
     * Number of entries in `participants`.
     */
    #[Required]
    public int $participants;

    /**
     * Highest number of participants present at the same time.
     */
    #[Required]
    public int $peak;

    /**
     * Participants currently in the meeting. 0 once the session has ended.
     */
    #[Required]
    public int $present;

    /**
     * True when the session has more than 50,000 participant and chat events and the response is built from the first 50,000.
     */
    #[Required]
    public bool $truncated;

    /**
     * `new Counts()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Counts::with(
     *   chatMessages: ..., participants: ..., peak: ..., present: ..., truncated: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Counts)
     *   ->withChatMessages(...)
     *   ->withParticipants(...)
     *   ->withPeak(...)
     *   ->withPresent(...)
     *   ->withTruncated(...)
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
        int $chatMessages,
        int $participants,
        int $peak,
        int $present,
        bool $truncated,
    ): self {
        $self = new self;

        $self['chatMessages'] = $chatMessages;
        $self['participants'] = $participants;
        $self['peak'] = $peak;
        $self['present'] = $present;
        $self['truncated'] = $truncated;

        return $self;
    }

    /**
     * Chat messages posted by participants.
     */
    public function withChatMessages(int $chatMessages): self
    {
        $self = clone $this;
        $self['chatMessages'] = $chatMessages;

        return $self;
    }

    /**
     * Number of entries in `participants`.
     */
    public function withParticipants(int $participants): self
    {
        $self = clone $this;
        $self['participants'] = $participants;

        return $self;
    }

    /**
     * Highest number of participants present at the same time.
     */
    public function withPeak(int $peak): self
    {
        $self = clone $this;
        $self['peak'] = $peak;

        return $self;
    }

    /**
     * Participants currently in the meeting. 0 once the session has ended.
     */
    public function withPresent(int $present): self
    {
        $self = clone $this;
        $self['present'] = $present;

        return $self;
    }

    /**
     * True when the session has more than 50,000 participant and chat events and the response is built from the first 50,000.
     */
    public function withTruncated(bool $truncated): self
    {
        $self = clone $this;
        $self['truncated'] = $truncated;

        return $self;
    }
}
