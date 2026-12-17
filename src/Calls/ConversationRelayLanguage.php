<?php

declare(strict_types=1);

namespace Telnyx\Calls;

use Telnyx\Calls\Actions\ConversationRelayTranscriptionEngineConfig;
use Telnyx\Calls\ConversationRelayLanguage\TranscriptionEngine;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AwsVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AzureVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ElevenLabsVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\InworldVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\MinimaxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ResembleVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\SonioxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\TelnyxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\XAIVoiceSettings;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type VoiceSettingsVariants from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings
 * @phpstan-import-type ConversationRelayTranscriptionEngineConfigShape from \Telnyx\Calls\Actions\ConversationRelayTranscriptionEngineConfig
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings
 *
 * @phpstan-type ConversationRelayLanguageShape = array{
 *   language: string,
 *   speechModel?: string|null,
 *   transcriptionEngine?: string|null|TranscriptionEngine|value-of<TranscriptionEngine>,
 *   transcriptionEngineConfig?: null|ConversationRelayTranscriptionEngineConfig|ConversationRelayTranscriptionEngineConfigShape,
 *   transcriptionProvider?: string|null,
 *   ttsProvider?: string|null,
 *   voice?: string|null,
 *   voiceSettings?: VoiceSettingsShape|null,
 * }
 */
final class ConversationRelayLanguage implements BaseModel
{
    /** @use SdkModel<ConversationRelayLanguageShape> */
    use SdkModel;

    /**
     * BCP 47 language tag for this language configuration.
     */
    #[Required]
    public string $language;

    /**
     * Conversation Relay speech model. Prefer `transcription_engine_config.transcription_model` when configuring speech-to-text.
     */
    #[Optional('speech_model')]
    public ?string $speechModel;

    /**
     * Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. When provided in a Conversation Relay language entry, Telnyx derives `transcription_provider` and `speech_model` for that language. Any other name is the unique name of a community-registered STT engine: its key goes in `transcription_engine_config.api_key_ref` and its model, if any, in `transcription_engine_config.transcription_model` — see [Community STT engines](/docs/voice/stt/community-engines).
     *
     * @var string|value-of<TranscriptionEngine>|null $transcriptionEngine
     */
    #[Optional('transcription_engine', enum: TranscriptionEngine::class)]
    public ?string $transcriptionEngine;

    /**
     * Engine-specific transcription settings for Conversation Relay. This accepts the same provider-specific options used by the Call Transcription Start command, such as `transcription_model`, without requiring the engine discriminator to be repeated inside this object. With Deepgram Flux (`deepgram/flux`), `interim_results`, `eot_threshold` and `eager_eot_threshold` control the interim prompts and the `eagerEndOfTurn` and `turnResumed` frames sent to your WebSocket server.
     */
    #[Optional('transcription_engine_config')]
    public ?ConversationRelayTranscriptionEngineConfig $transcriptionEngineConfig;

    /**
     * Conversation Relay transcription provider name. Prefer `transcription_engine` when configuring speech-to-text.
     */
    #[Optional('transcription_provider')]
    public ?string $transcriptionProvider;

    /**
     * Text-to-speech provider for this language. If omitted and `voice` is provided, Telnyx derives the provider from the voice identifier.
     */
    #[Optional('tts_provider')]
    public ?string $ttsProvider;

    /**
     * Voice identifier for this language.
     */
    #[Optional]
    public ?string $voice;

    /**
     * The settings associated with the voice selected. `background_audio` replaces the session's background audio while this language is active; a language without one uses the top-level `voice_settings.background_audio`.
     *
     * @var VoiceSettingsVariants|null $voiceSettings
     */
    #[Optional('voice_settings', union: VoiceSettings::class)]
    public ElevenLabsVoiceSettings|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XAIVoiceSettings|SonioxVoiceSettings|null $voiceSettings;

    /**
     * `new ConversationRelayLanguage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConversationRelayLanguage::with(language: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConversationRelayLanguage)->withLanguage(...)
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
     * @param string|TranscriptionEngine|value-of<TranscriptionEngine>|null $transcriptionEngine
     * @param ConversationRelayTranscriptionEngineConfig|ConversationRelayTranscriptionEngineConfigShape|null $transcriptionEngineConfig
     * @param VoiceSettingsShape|null $voiceSettings
     */
    public static function with(
        string $language,
        ?string $speechModel = null,
        TranscriptionEngine|string|null $transcriptionEngine = null,
        ConversationRelayTranscriptionEngineConfig|array|null $transcriptionEngineConfig = null,
        ?string $transcriptionProvider = null,
        ?string $ttsProvider = null,
        ?string $voice = null,
        ElevenLabsVoiceSettings|array|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XAIVoiceSettings|SonioxVoiceSettings|null $voiceSettings = null,
    ): self {
        $self = new self;

        $self['language'] = $language;

        null !== $speechModel && $self['speechModel'] = $speechModel;
        null !== $transcriptionEngine && $self['transcriptionEngine'] = $transcriptionEngine;
        null !== $transcriptionEngineConfig && $self['transcriptionEngineConfig'] = $transcriptionEngineConfig;
        null !== $transcriptionProvider && $self['transcriptionProvider'] = $transcriptionProvider;
        null !== $ttsProvider && $self['ttsProvider'] = $ttsProvider;
        null !== $voice && $self['voice'] = $voice;
        null !== $voiceSettings && $self['voiceSettings'] = $voiceSettings;

        return $self;
    }

    /**
     * BCP 47 language tag for this language configuration.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Conversation Relay speech model. Prefer `transcription_engine_config.transcription_model` when configuring speech-to-text.
     */
    public function withSpeechModel(string $speechModel): self
    {
        $self = clone $this;
        $self['speechModel'] = $speechModel;

        return $self;
    }

    /**
     * Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. When provided in a Conversation Relay language entry, Telnyx derives `transcription_provider` and `speech_model` for that language. Any other name is the unique name of a community-registered STT engine: its key goes in `transcription_engine_config.api_key_ref` and its model, if any, in `transcription_engine_config.transcription_model` — see [Community STT engines](/docs/voice/stt/community-engines).
     *
     * @param string|TranscriptionEngine|value-of<TranscriptionEngine> $transcriptionEngine
     */
    public function withTranscriptionEngine(
        TranscriptionEngine|string $transcriptionEngine
    ): self {
        $self = clone $this;
        $self['transcriptionEngine'] = $transcriptionEngine;

        return $self;
    }

    /**
     * Engine-specific transcription settings for Conversation Relay. This accepts the same provider-specific options used by the Call Transcription Start command, such as `transcription_model`, without requiring the engine discriminator to be repeated inside this object. With Deepgram Flux (`deepgram/flux`), `interim_results`, `eot_threshold` and `eager_eot_threshold` control the interim prompts and the `eagerEndOfTurn` and `turnResumed` frames sent to your WebSocket server.
     *
     * @param ConversationRelayTranscriptionEngineConfig|ConversationRelayTranscriptionEngineConfigShape $transcriptionEngineConfig
     */
    public function withTranscriptionEngineConfig(
        ConversationRelayTranscriptionEngineConfig|array $transcriptionEngineConfig
    ): self {
        $self = clone $this;
        $self['transcriptionEngineConfig'] = $transcriptionEngineConfig;

        return $self;
    }

    /**
     * Conversation Relay transcription provider name. Prefer `transcription_engine` when configuring speech-to-text.
     */
    public function withTranscriptionProvider(
        string $transcriptionProvider
    ): self {
        $self = clone $this;
        $self['transcriptionProvider'] = $transcriptionProvider;

        return $self;
    }

    /**
     * Text-to-speech provider for this language. If omitted and `voice` is provided, Telnyx derives the provider from the voice identifier.
     */
    public function withTtsProvider(string $ttsProvider): self
    {
        $self = clone $this;
        $self['ttsProvider'] = $ttsProvider;

        return $self;
    }

    /**
     * Voice identifier for this language.
     */
    public function withVoice(string $voice): self
    {
        $self = clone $this;
        $self['voice'] = $voice;

        return $self;
    }

    /**
     * The settings associated with the voice selected. `background_audio` replaces the session's background audio while this language is active; a language without one uses the top-level `voice_settings.background_audio`.
     *
     * @param VoiceSettingsShape $voiceSettings
     */
    public function withVoiceSettings(
        ElevenLabsVoiceSettings|array|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XAIVoiceSettings|SonioxVoiceSettings $voiceSettings,
    ): self {
        $self = clone $this;
        $self['voiceSettings'] = $voiceSettings;

        return $self;
    }
}
