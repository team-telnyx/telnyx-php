<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data;

/**
 * Where `title` came from. `calendar` is the title of the calendar event the session was scheduled from. `meeting` is the title the meeting showed the bot after it joined, which can be a generic platform title. Null when `title` is null.
 */
enum TitleSource: string
{
    case CALENDAR = 'calendar';

    case MEETING = 'meeting';
}
