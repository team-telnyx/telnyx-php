<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroup;

/**
 * The meeting platform the group's accounts sign in to.
 */
enum Platform: string
{
    case GOOGLE_MEET = 'google_meet';

    case TEAMS = 'teams';
}
