<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
 *
 * @phpstan-import-type PredefinedMediaShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia
 * @phpstan-import-type MediaURLShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL
 * @phpstan-import-type MediaNameShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName
 *
 * @phpstan-type ConversationRelayBackgroundAudioVariants = PredefinedMedia|MediaURL|MediaName
 * @phpstan-type ConversationRelayBackgroundAudioShape = ConversationRelayBackgroundAudioVariants|PredefinedMediaShape|MediaURLShape|MediaNameShape
 */
final class ConversationRelayBackgroundAudio implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [PredefinedMedia::class, MediaURL::class, MediaName::class];
    }
}
