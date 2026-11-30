<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files\FileEntry;

/**
 * What the path is: a regular `file`, a `directory`, a `symlink`, or `other`
 * (a device, FIFO or socket).
 */
enum Type: string
{
    case FILE = 'file';

    case DIRECTORY = 'directory';

    case SYMLINK = 'symlink';

    case OTHER = 'other';
}
