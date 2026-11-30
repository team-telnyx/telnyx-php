<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\ParticipantEvent;

/**
 * Whether the participant joined or left.
 */
enum Type: string
{
    case JOIN = 'join';

    case LEAVE = 'leave';
}
