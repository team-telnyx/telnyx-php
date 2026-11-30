<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSession\Config;

/**
 * Non-default placement of participant video while a screen is shared. Omitted for the default overlap behavior.
 */
enum RecordingScreenshareParticipants: string
{
    case BESIDE = 'beside';

    case HIDE = 'hide';
}
