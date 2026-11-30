<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity;

/**
 * Whether the number's owner is a `person` or a `business`. Null when not available.
 */
enum EntityType: string
{
    case PERSON = 'person';

    case BUSINESS = 'business';
}
