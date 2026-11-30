<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs\ExecKillParams;

/**
 * Default `SIGKILL`.
 */
enum Signal: string
{
    case SIGTERM = 'SIGTERM';

    case SIGKILL = 'SIGKILL';

    case SIGINT = 'SIGINT';

    case SIGHUP = 'SIGHUP';

    case SIGQUIT = 'SIGQUIT';

    case SIGUSR1 = 'SIGUSR1';

    case SIGUSR2 = 'SIGUSR2';
}
