<?php

declare(strict_types=1);

namespace Telnyx\MessagingProfiles\AutorespConfigs\MessagingAutoRespConfigCreateSchema;

/**
 * What a matching inbound message does: `stop` opts the sender out (creates a block rule), `start` opts them back in (removes it), and `info` only sends `resp_text`.
 */
enum Op: string
{
    case START = 'start';

    case STOP = 'stop';

    case INFO = 'info';
}
