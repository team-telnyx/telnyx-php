<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants;

use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaName;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaURL;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\PredefinedMedia;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageBoost;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-import-type BackgroundAudioVariants from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio
 * @phpstan-import-type ToolCallAudioVariants from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio
 * @phpstan-import-type BackgroundAudioShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio
 * @phpstan-import-type ToolCallAudioShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio
 *
 * @phpstan-type InferenceEmbeddingVoiceSettingsShape = array{
 *   voice: string,
 *   apiKeyRef?: string|null,
 *   backgroundAudio?: BackgroundAudioShape|null,
 *   expressiveMode?: bool|null,
 *   language?: string|null,
 *   languageBoost?: null|LanguageBoost|value-of<LanguageBoost>,
 *   similarityBoost?: float|null,
 *   style?: float|null,
 *   temperature?: float|null,
 *   toolCallAudio?: ToolCallAudioShape|null,
 *   useSpeakerBoost?: bool|null,
 *   voiceSpeed?: float|null,
 * }
 */
final class InferenceEmbeddingVoiceSettings implements BaseModel
{
    /** @use SdkModel<InferenceEmbeddingVoiceSettingsShape> */
    use SdkModel;

    /**
     * The voice to be used by the voice assistant. Check the full list of [available voices](https://developers.telnyx.com/docs/voice/tts/available-voices) via our voices API.
     * To use ElevenLabs, you must reference your ElevenLabs API key as an integration secret under the `api_key_ref` field. See [integration secrets documentation](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) for details. For Telnyx voices, use `Telnyx.<model_id>.<voice_id>` (e.g. Telnyx.KokoroTTS.af_heart). For Soniox voices, use `Soniox.tts-rt-v2.<voice_id>` (e.g. Soniox.tts-rt-v2.Emma); every Soniox voice speaks all supported languages. For ElevenLabs voices, use `ElevenLabs.<model_id>.<voice_id>` (e.g. `ElevenLabs.eleven_flash_v2_5.cgSgspJ2msm6clMCkdW9`), with the `ElevenLabs` prefix written exactly as shown. The voice must exist in the ElevenLabs account behind `api_key_ref`, and `<model_id>` must be a model that voice supports: list the exact identifiers with the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices) by passing `provider=elevenlabs` and your ElevenLabs API key. Voices that list no models, such as instant clones and designed voices, also accept `ElevenLabs.<voice_id>`, which uses ElevenLabs' default model. With `eleven_v3` and `eleven_v4` models only `temperature` is applied; `similarity_boost`, `style`, `use_speaker_boost` and `voice_speed` have no effect.
     * The voice portion of the identifier supports [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx.Ultra.{{voice_id}}`). The variable is resolved at call time from your dynamic variables webhook, allowing you to select the voice dynamically per call.
     */
    #[Required]
    public string $voice;

    /**
     * The `identifier` for an integration secret [/v2/integration_secrets](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) that refers to your ElevenLabs API key. Warning: Free plans are unlikely to work with this integration.
     */
    #[Optional('api_key_ref')]
    public ?string $apiKeyRef;

    /**
     * Optional background audio to play on the call. Use a predefined media bed, or supply a looped MP3 URL. If a media URL is chosen in the portal, customers can preview it before saving.
     *
     * @var BackgroundAudioVariants|null $backgroundAudio
     */
    #[Optional('background_audio')]
    public PredefinedMedia|MediaURL|MediaName|null $backgroundAudio;

    /**
     * Enables emotionally expressive speech using SSML emotion tags. When enabled, the assistant uses audio tags like angry, excited, content, and sad to add emotional nuance. Only supported for Telnyx Ultra voices.
     */
    #[Optional('expressive_mode')]
    public ?bool $expressiveMode;

    /**
     * Two-letter ISO 639-1 code of the language the voice speaks, for example `es`. Only applicable to Soniox voices, which speak every language of their model. When unset, the voice speaks English.
     */
    #[Optional(nullable: true)]
    public ?string $language;

    /**
     * Enhances recognition for specific languages and dialects during MiniMax TTS synthesis. Default is null (no boost). Set to 'auto' for automatic language detection. Only applicable when using MiniMax voices.
     *
     * @var value-of<LanguageBoost>|null $languageBoost
     */
    #[Optional('language_boost', enum: LanguageBoost::class, nullable: true)]
    public ?string $languageBoost;

    /**
     * Determines how closely the AI should adhere to the original voice when attempting to replicate it. Only applicable when using ElevenLabs.
     */
    #[Optional('similarity_boost')]
    public ?float $similarityBoost;

    /**
     * Determines the style exaggeration of the voice. Amplifies speaker style but consumes additional resources when set above 0. Only applicable when using ElevenLabs.
     */
    #[Optional]
    public ?float $style;

    /**
     * Determines how stable the voice is and the randomness between each generation. Lower values create a broader emotional range; higher values produce more consistent, monotonous output. Only applicable when using ElevenLabs, where it sets the voice's stability. When unset, the stability saved on the voice in your ElevenLabs account applies.
     */
    #[Optional]
    public ?float $temperature;

    /**
     * Optional sound played to the caller while the assistant runs a tool (for example a webhook or MCP tool). It replaces the background audio until the tool responds, then the background audio resumes. Defaults to null, which plays no sound; send `null` on update to clear it. Not played in conference calls.
     *
     * @var ToolCallAudioVariants|null $toolCallAudio
     */
    #[Optional('tool_call_audio', nullable: true)]
    public \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia|InferenceEmbeddingVoiceSettings\ToolCallAudio\MediaURL|null $toolCallAudio;

    /**
     * Amplifies similarity to the original speaker voice. Increases computational load and latency slightly. Only applicable when using ElevenLabs.
     */
    #[Optional('use_speaker_boost')]
    public ?bool $useSpeakerBoost;

    /**
     * The speed of the voice in the range [0.6, 1.5]. 1.0 is the default speed. Larger numbers make the voice faster, smaller numbers make it slower. Applies to Telnyx `Ultra` voices; values outside this range are rejected by the synthesis engine. Soniox voices support a speed range of 0.7 to 1.3. For ElevenLabs voices this sets the ElevenLabs speed, limited to 0.7 to 1.2: values outside that range are clamped to the nearest bound.
     */
    #[Optional('voice_speed')]
    public ?float $voiceSpeed;

    /**
     * `new InferenceEmbeddingVoiceSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InferenceEmbeddingVoiceSettings::with(voice: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InferenceEmbeddingVoiceSettings)->withVoice(...)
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
     * @param Omitted|LanguageBoost|value-of<LanguageBoost>|null $languageBoost
     * @param ToolCallAudioShape|Omitted|null $toolCallAudio
     * @param BackgroundAudioShape|null $backgroundAudio
     */
    public static function with(
        string $voice,
        string|Omitted|null $language = Omitted::VALUE,
        Omitted|LanguageBoost|string|null $languageBoost = Omitted::VALUE,
        Omitted|InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia|array|InferenceEmbeddingVoiceSettings\ToolCallAudio\MediaURL|null $toolCallAudio = Omitted::VALUE,
        ?string $apiKeyRef = null,
        PredefinedMedia|array|MediaURL|MediaName|null $backgroundAudio = null,
        ?bool $expressiveMode = null,
        ?float $similarityBoost = null,
        ?float $style = null,
        ?float $temperature = null,
        ?bool $useSpeakerBoost = null,
        ?float $voiceSpeed = null,
    ): self {
        $self = new self;

        $self['voice'] = $voice;

        null !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        null !== $backgroundAudio && $self['backgroundAudio'] = $backgroundAudio;
        null !== $expressiveMode && $self['expressiveMode'] = $expressiveMode;
        Omitted::VALUE !== $language && $self['language'] = $language;
        Omitted::VALUE !== $languageBoost && $self['languageBoost'] = $languageBoost;
        null !== $similarityBoost && $self['similarityBoost'] = $similarityBoost;
        null !== $style && $self['style'] = $style;
        null !== $temperature && $self['temperature'] = $temperature;
        Omitted::VALUE !== $toolCallAudio && $self['toolCallAudio'] = $toolCallAudio;
        null !== $useSpeakerBoost && $self['useSpeakerBoost'] = $useSpeakerBoost;
        null !== $voiceSpeed && $self['voiceSpeed'] = $voiceSpeed;

        return $self;
    }

    /**
     * The voice to be used by the voice assistant. Check the full list of [available voices](https://developers.telnyx.com/docs/voice/tts/available-voices) via our voices API.
     * To use ElevenLabs, you must reference your ElevenLabs API key as an integration secret under the `api_key_ref` field. See [integration secrets documentation](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) for details. For Telnyx voices, use `Telnyx.<model_id>.<voice_id>` (e.g. Telnyx.KokoroTTS.af_heart). For Soniox voices, use `Soniox.tts-rt-v2.<voice_id>` (e.g. Soniox.tts-rt-v2.Emma); every Soniox voice speaks all supported languages. For ElevenLabs voices, use `ElevenLabs.<model_id>.<voice_id>` (e.g. `ElevenLabs.eleven_flash_v2_5.cgSgspJ2msm6clMCkdW9`), with the `ElevenLabs` prefix written exactly as shown. The voice must exist in the ElevenLabs account behind `api_key_ref`, and `<model_id>` must be a model that voice supports: list the exact identifiers with the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices) by passing `provider=elevenlabs` and your ElevenLabs API key. Voices that list no models, such as instant clones and designed voices, also accept `ElevenLabs.<voice_id>`, which uses ElevenLabs' default model. With `eleven_v3` and `eleven_v4` models only `temperature` is applied; `similarity_boost`, `style`, `use_speaker_boost` and `voice_speed` have no effect.
     * The voice portion of the identifier supports [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx.Ultra.{{voice_id}}`). The variable is resolved at call time from your dynamic variables webhook, allowing you to select the voice dynamically per call.
     */
    public function withVoice(string $voice): self
    {
        $self = clone $this;
        $self['voice'] = $voice;

        return $self;
    }

    /**
     * The `identifier` for an integration secret [/v2/integration_secrets](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) that refers to your ElevenLabs API key. Warning: Free plans are unlikely to work with this integration.
     */
    public function withAPIKeyRef(string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * Optional background audio to play on the call. Use a predefined media bed, or supply a looped MP3 URL. If a media URL is chosen in the portal, customers can preview it before saving.
     *
     * @param BackgroundAudioShape $backgroundAudio
     */
    public function withBackgroundAudio(
        PredefinedMedia|array|MediaURL|MediaName $backgroundAudio
    ): self {
        $self = clone $this;
        $self['backgroundAudio'] = $backgroundAudio;

        return $self;
    }

    /**
     * Enables emotionally expressive speech using SSML emotion tags. When enabled, the assistant uses audio tags like angry, excited, content, and sad to add emotional nuance. Only supported for Telnyx Ultra voices.
     */
    public function withExpressiveMode(bool $expressiveMode): self
    {
        $self = clone $this;
        $self['expressiveMode'] = $expressiveMode;

        return $self;
    }

    /**
     * Two-letter ISO 639-1 code of the language the voice speaks, for example `es`. Only applicable to Soniox voices, which speak every language of their model. When unset, the voice speaks English.
     */
    public function withLanguage(?string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Enhances recognition for specific languages and dialects during MiniMax TTS synthesis. Default is null (no boost). Set to 'auto' for automatic language detection. Only applicable when using MiniMax voices.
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
     * Determines how closely the AI should adhere to the original voice when attempting to replicate it. Only applicable when using ElevenLabs.
     */
    public function withSimilarityBoost(float $similarityBoost): self
    {
        $self = clone $this;
        $self['similarityBoost'] = $similarityBoost;

        return $self;
    }

    /**
     * Determines the style exaggeration of the voice. Amplifies speaker style but consumes additional resources when set above 0. Only applicable when using ElevenLabs.
     */
    public function withStyle(float $style): self
    {
        $self = clone $this;
        $self['style'] = $style;

        return $self;
    }

    /**
     * Determines how stable the voice is and the randomness between each generation. Lower values create a broader emotional range; higher values produce more consistent, monotonous output. Only applicable when using ElevenLabs, where it sets the voice's stability. When unset, the stability saved on the voice in your ElevenLabs account applies.
     */
    public function withTemperature(float $temperature): self
    {
        $self = clone $this;
        $self['temperature'] = $temperature;

        return $self;
    }

    /**
     * Optional sound played to the caller while the assistant runs a tool (for example a webhook or MCP tool). It replaces the background audio until the tool responds, then the background audio resumes. Defaults to null, which plays no sound; send `null` on update to clear it. Not played in conference calls.
     *
     * @param ToolCallAudioShape|null $toolCallAudio
     */
    public function withToolCallAudio(
        InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia|array|InferenceEmbeddingVoiceSettings\ToolCallAudio\MediaURL|null $toolCallAudio,
    ): self {
        $self = clone $this;
        $self['toolCallAudio'] = $toolCallAudio;

        return $self;
    }

    /**
     * Amplifies similarity to the original speaker voice. Increases computational load and latency slightly. Only applicable when using ElevenLabs.
     */
    public function withUseSpeakerBoost(bool $useSpeakerBoost): self
    {
        $self = clone $this;
        $self['useSpeakerBoost'] = $useSpeakerBoost;

        return $self;
    }

    /**
     * The speed of the voice in the range [0.6, 1.5]. 1.0 is the default speed. Larger numbers make the voice faster, smaller numbers make it slower. Applies to Telnyx `Ultra` voices; values outside this range are rejected by the synthesis engine. Soniox voices support a speed range of 0.7 to 1.3. For ElevenLabs voices this sets the ElevenLabs speed, limited to 0.7 to 1.2: values outside that range are clamped to the nearest bound.
     */
    public function withVoiceSpeed(float $voiceSpeed): self
    {
        $self = clone $this;
        $self['voiceSpeed'] = $voiceSpeed;

        return $self;
    }
}
