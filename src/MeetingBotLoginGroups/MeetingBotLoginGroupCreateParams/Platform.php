<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams;

enum Platform: string
{
    case GOOGLE_MEET = 'google_meet';

    case TEAMS = 'teams';
}
