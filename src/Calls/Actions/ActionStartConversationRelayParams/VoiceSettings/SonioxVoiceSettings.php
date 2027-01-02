<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;
use Telnyx\Calls\Actions\SonioxVoiceSettings\Type;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ConversationRelayBackgroundAudioVariants from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 * @phpstan-import-type ConversationRelayBackgroundAudioShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 *
 * @phpstan-type SonioxVoiceSettingsShape = array{
 *   type: Type|value-of<Type>,
 *   reduceSilence?: bool|null,
 *   speed?: float|null,
 *   backgroundAudio?: ConversationRelayBackgroundAudioShape|null,
 * }
 */
final class SonioxVoiceSettings implements BaseModel
{
    /** @use SdkModel<SonioxVoiceSettingsShape> */
    use SdkModel;

    /**
     * Voice settings provider type.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Shortens the pauses between words.
     */
    #[Optional('reduce_silence')]
    public ?bool $reduceSilence;

    /**
     * Speaking rate. 1.0 is normal speed.
     */
    #[Optional]
    public ?float $speed;

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @var ConversationRelayBackgroundAudioVariants|null $backgroundAudio
     */
    #[Optional('background_audio')]
    public PredefinedMedia|MediaURL|MediaName|null $backgroundAudio;

    /**
     * `new SonioxVoiceSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SonioxVoiceSettings::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SonioxVoiceSettings)->withType(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Type|value-of<Type> $type
     * @param ConversationRelayBackgroundAudioShape|null $backgroundAudio
     */
    public static function with(
        Type|string $type,
        ?bool $reduceSilence = null,
        ?float $speed = null,
        PredefinedMedia|array|MediaURL|MediaName|null $backgroundAudio = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $reduceSilence && $self['reduceSilence'] = $reduceSilence;
        null !== $speed && $self['speed'] = $speed;
        null !== $backgroundAudio && $self['backgroundAudio'] = $backgroundAudio;

        return $self;
    }

    /**
     * Voice settings provider type.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Shortens the pauses between words.
     */
    public function withReduceSilence(bool $reduceSilence): self
    {
        $self = clone $this;
        $self['reduceSilence'] = $reduceSilence;

        return $self;
    }

    /**
     * Speaking rate. 1.0 is normal speed.
     */
    public function withSpeed(float $speed): self
    {
        $self = clone $this;
        $self['speed'] = $speed;

        return $self;
    }

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @param ConversationRelayBackgroundAudioShape $backgroundAudio
     */
    public function withBackgroundAudio(
        PredefinedMedia|array|MediaURL|MediaName $backgroundAudio
    ): self {
        $self = clone $this;
        $self['backgroundAudio'] = $backgroundAudio;

        return $self;
    }
}
