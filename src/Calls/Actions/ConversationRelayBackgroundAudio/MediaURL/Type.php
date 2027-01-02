<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;

/**
 * Provide a direct URL to an audio file. The audio loops during the relay session.
 */
enum Type: string
{
    case MEDIA_URL = 'media_url';
}
