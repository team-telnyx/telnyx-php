<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

/**
 * Which output stream a line came from.
 */
enum LogStream: string
{
    case STDOUT = 'stdout';

    case STDERR = 'stderr';
}
