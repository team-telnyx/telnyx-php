<?php

declare(strict_types=1);

namespace Telnyx\Iam\Actions\IamAction;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case ACTION = 'action';
}
