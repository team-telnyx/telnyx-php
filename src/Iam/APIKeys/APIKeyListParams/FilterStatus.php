<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\APIKeyListParams;

enum FilterStatus: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';
}
