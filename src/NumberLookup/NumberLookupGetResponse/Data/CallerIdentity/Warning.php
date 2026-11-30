<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity;

enum Warning: string
{
    case INVALID_INPUT = 'invalid_input';

    case MISSING_INPUT = 'missing_input';

    case INTERNATIONAL_NOT_AUTHORIZED = 'international_not_authorized';

    case NOT_AVAILABLE = 'not_available';
}
