<?php

declare(strict_types=1);

namespace Telnyx\Calls\CallDialParams;

/**
 * If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg. When park_after_unbridge is set, link_to becomes required.
 */
enum ParkAfterUnbridge: string
{
    case SELF = 'self';
}
