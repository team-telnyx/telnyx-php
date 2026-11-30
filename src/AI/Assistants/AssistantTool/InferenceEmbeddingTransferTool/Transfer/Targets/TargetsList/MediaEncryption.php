<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\Targets\TargetsList;

/**
 * Media encryption for the transfer leg: `SRTP` (SDES-SRTP) or `DTLS` (DTLS-SRTP). Applies when `to` is a SIP URI; ignored for phone numbers.
 */
enum MediaEncryption: string
{
    case DISABLED = 'disabled';

    case SRTP = 'SRTP';

    case DTLS = 'DTLS';
}
