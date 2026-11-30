<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\ServiceAccountListParams;

enum FilterStatus: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';
}
