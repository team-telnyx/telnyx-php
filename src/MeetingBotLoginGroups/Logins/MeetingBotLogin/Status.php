<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\Logins\MeetingBotLogin;

/**
 * `unused`: no sign-in attempted yet. `ready`: the last sign-in succeeded, or only one has failed since. `failing`: two or more sign-ins failed in a row; fix the account and upload the login again to reset it.
 */
enum Status: string
{
    case UNUSED = 'unused';

    case READY = 'ready';

    case FAILING = 'failing';
}
