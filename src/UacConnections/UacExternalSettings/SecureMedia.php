<?php

declare(strict_types=1);

namespace Telnyx\UacConnections\UacExternalSettings;

/**
 * Controls media encryption for calls from Telnyx to the external PBX. auto follows the SIP transport: SRTP with TLS, plain RTP with UDP or TCP. always requires SRTP on any transport. never uses plain RTP on any transport, including TLS. This does not change SIP signaling transport or PBX-to-Telnyx media behavior. Omit on update to preserve the saved value; send auto to restore transport-based behavior. Null and values outside the enum are rejected.
 */
enum SecureMedia: string
{
    case AUTO = 'auto';

    case ALWAYS = 'always';

    case NEVER = 'never';
}
