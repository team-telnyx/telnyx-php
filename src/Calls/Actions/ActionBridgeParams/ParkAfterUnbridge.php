<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionBridgeParams;

/**
 * Specifies behavior after the bridge ends (i.e. the opposite leg either hangs up or is transferred). If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg.
 */
enum ParkAfterUnbridge: string
{
    case SELF = 'self';

    case BOTH = 'both';
}
