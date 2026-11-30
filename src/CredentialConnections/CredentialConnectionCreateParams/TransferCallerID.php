<?php

declare(strict_types=1);

namespace Telnyx\CredentialConnections\CredentialConnectionCreateParams;

/**
 * Selects the caller ID presented to the destination of a SIP REFER transfer: from-transferee uses the number of the party being transferred, from-transferor the number of the party initiating the transfer. Optional; defaults to from-transferee when omitted on creation. Only from-transferee and from-transferor are accepted; null and other values are rejected. This API provisions the preference; dialplan behavior is implemented separately.
 */
enum TransferCallerID: string
{
    case FROM_TRANSFEREE = 'from-transferee';

    case FROM_TRANSFEROR = 'from-transferor';
}
