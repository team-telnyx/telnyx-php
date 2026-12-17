<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSession\Config\SignIn;

enum Mode: string
{
    case ONLY_IF_REQUIRED = 'only_if_required';

    case ALWAYS = 'always';
}
