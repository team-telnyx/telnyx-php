<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data\Participant;

/**
 * `present`: the session is live and the participant is in the meeting. `left`: a leave was observed. `present_at_end`: the session ended while the participant was still in the meeting, so no leave was observed.
 */
enum Status: string
{
    case PRESENT = 'present';

    case LEFT = 'left';

    case PRESENT_AT_END = 'present_at_end';
}
