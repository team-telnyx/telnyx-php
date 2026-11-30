<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\Targets\TargetsList;

/**
 * SIP signaling transport for the transfer leg. Use `TLS` for endpoints that only accept TLS (typically on port 5061), such as Cisco Webex. Applies when `to` is a SIP URI; ignored for phone numbers.
 */
enum SipTransportProtocol: string
{
    case UDP = 'UDP';

    case TCP = 'TCP';

    case TLS = 'TLS';
}
