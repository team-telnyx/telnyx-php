<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams\SignIn;

/**
 * `only_if_required` joins as a guest first and signs in only when the meeting requires an account. `always` signs in before the first join attempt, which adds join time.
 */
enum Mode: string
{
    case ONLY_IF_REQUIRED = 'only_if_required';

    case ALWAYS = 'always';
}
