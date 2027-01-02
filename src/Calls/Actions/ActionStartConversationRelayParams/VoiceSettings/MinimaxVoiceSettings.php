<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\MinimaxVoiceSettings\LanguageBoost;
use Telnyx\MinimaxVoiceSettings\Type;

/**
 * @phpstan-import-type ConversationRelayBackgroundAudioVariants from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 * @phpstan-import-type ConversationRelayBackgroundAudioShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 *
 * @phpstan-type MinimaxVoiceSettingsShape = array{
 *   type: Type|value-of<Type>,
 *   languageBoost?: null|LanguageBoost|value-of<LanguageBoost>,
 *   pitch?: int|null,
 *   speed?: float|null,
 *   vol?: float|null,
 *   backgroundAudio?: ConversationRelayBackgroundAudioShape|null,
 * }
 */
final class MinimaxVoiceSettings implements BaseModel
{
    /** @use SdkModel<MinimaxVoiceSettingsShape> */
    use SdkModel;

    /**
     * Voice settings provider type.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Enhances recognition for specific languages and dialects during MiniMax TTS synthesis. Default is null (no boost). Set to 'auto' for automatic language detection.
     *
     * @var value-of<LanguageBoost>|null $languageBoost
     */
    #[Optional('language_boost', enum: LanguageBoost::class, nullable: true)]
    public ?string $languageBoost;

    /**
     * Voice pitch adjustment. Default is 0.
     */
    #[Optional]
    public ?int $pitch;

    /**
     * Speech speed multiplier. Default is 1.0.
     */
    #[Optional]
    public ?float $speed;

    /**
     * Speech volume multiplier. Default is 1.0.
     */
    #[Optional]
    public ?float $vol;

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @var ConversationRelayBackgroundAudioVariants|null $backgroundAudio
     */
    #[Optional('background_audio')]
    public PredefinedMedia|MediaURL|MediaName|null $backgroundAudio;

    /**
     * `new MinimaxVoiceSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MinimaxVoiceSettings::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MinimaxVoiceSettings)->withType(...)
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
     * @param Omitted|LanguageBoost|value-of<LanguageBoost>|null $languageBoost
     * @param ConversationRelayBackgroundAudioShape|null $backgroundAudio
     */
    public static function with(
        Type|string $type,
        Omitted|LanguageBoost|string|null $languageBoost = Omitted::VALUE,
        ?int $pitch = null,
        ?float $speed = null,
        ?float $vol = null,
        PredefinedMedia|array|MediaURL|MediaName|null $backgroundAudio = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        Omitted::VALUE !== $languageBoost && $self['languageBoost'] = $languageBoost;
        null !== $pitch && $self['pitch'] = $pitch;
        null !== $speed && $self['speed'] = $speed;
        null !== $vol && $self['vol'] = $vol;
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
     * Enhances recognition for specific languages and dialects during MiniMax TTS synthesis. Default is null (no boost). Set to 'auto' for automatic language detection.
     *
     * @param LanguageBoost|value-of<LanguageBoost>|null $languageBoost
     */
    public function withLanguageBoost(
        LanguageBoost|string|null $languageBoost
    ): self {
        $self = clone $this;
        $self['languageBoost'] = $languageBoost;

        return $self;
    }

    /**
     * Voice pitch adjustment. Default is 0.
     */
    public function withPitch(int $pitch): self
    {
        $self = clone $this;
        $self['pitch'] = $pitch;

        return $self;
    }

    /**
     * Speech speed multiplier. Default is 1.0.
     */
    public function withSpeed(float $speed): self
    {
        $self = clone $this;
        $self['speed'] = $speed;

        return $self;
    }

    /**
     * Speech volume multiplier. Default is 1.0.
     */
    public function withVol(float $vol): self
    {
        $self = clone $this;
        $self['vol'] = $vol;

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
