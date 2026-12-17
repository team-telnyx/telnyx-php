<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;

/**
 * The predefined media to use. `silence` plays no background audio.
 */
enum Value: string
{
    case OFFICE = 'office';

    case SILENCE = 'silence';
}
