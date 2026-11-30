<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\APIKeyListParams;

/**
 * Leaves out the keys with this status.
 */
enum FilterStatusNe: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';
}
