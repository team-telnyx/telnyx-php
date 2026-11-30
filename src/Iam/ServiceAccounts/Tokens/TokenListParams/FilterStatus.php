<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams;

enum FilterStatus: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';

    case EXPIRED = 'expired';
}
