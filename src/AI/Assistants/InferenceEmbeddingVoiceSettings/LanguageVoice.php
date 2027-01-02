<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings;

use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice\LanguageBoost;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice\Region;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Voice settings the assistant switches to when the caller's language is detected. Fields left unset are inherited from the parent voice_settings.
 *
 * @phpstan-type LanguageVoiceShape = array{
 *   language: string,
 *   voice: string,
 *   apiKeyRef?: string|null,
 *   expressiveMode?: bool|null,
 *   languageBoost?: null|\Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice\LanguageBoost|value-of<\Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice\LanguageBoost>,
 *   region?: null|string|Region|value-of<Region>,
 *   repetitionPenalty?: float|null,
 *   similarityBoost?: float|null,
 *   style?: float|null,
 *   temperature?: float|null,
 *   topP?: float|null,
 *   useSpeakerBoost?: bool|null,
 *   voiceSpeed?: float|null,
 * }
 */
final class LanguageVoice implements BaseModel
{
    /** @use SdkModel<LanguageVoiceShape> */
    use SdkModel;

    /**
     * Two-letter ISO 639-1 code of the detected language this entry applies to (e.g. `es`). Also the synthesis language for Soniox and AssemblyAI voices.
     */
    #[Required]
    public string $language;

    /**
     * Voice to speak with, in the same format as voice_settings.voice. Cannot use OpenAI Live, PersonaPlex, NemotronLabs VoiceChat, or Grok voices.
     */
    #[Required]
    public string $voice;

    /**
     * The `identifier` for an integration secret that refers to this entry's voice provider API key, when the entry uses a different provider key than the parent voice settings. Blank or null inherits the parent key.
     */
    #[Optional('api_key_ref', nullable: true)]
    public ?string $apiKeyRef;

    /**
     * Expressive Mode for the entry's voice, as in voice_settings.expressive_mode. Only supported for Telnyx Ultra and xAI voices.
     */
    #[Optional('expressive_mode', nullable: true)]
    public ?bool $expressiveMode;

    /**
     * Language boost for the entry's voice. The accepted values depend on the entry's voice (the common set below is the superset; the API rejects a value the entry's voice does not accept). Set to `auto` for automatic language detection. Dynamic variable templates are only supported on the assistant-level `voice_settings.language_boost`, not on an entry.
     *
     * The plain language names here are the common superset; the regional locales in this list are accepted only when the entry's voice is a Telnyx Ultra voice (`Telnyx.Ultra.*`), which also accepts them in `<base>-<REGION>` form (`es-MX`, `en-GB`, …), canonicalized the same way as the parent `voice_settings.language_boost`.
     *
     * @var value-of<LanguageBoost>|null $languageBoost
     */
    #[Optional(
        'language_boost',
        enum: LanguageBoost::class,
        nullable: true,
    )]
    public ?string $languageBoost;

    /**
     * ElevenLabs data residency stack that this entry's `api_key_ref` belongs to: `global` or a two-letter region code (e.g. `eu`). Requires the entry's own `api_key_ref`.
     *
     * @var string|value-of<Region>|null $region
     */
    #[Optional(enum: Region::class)]
    public ?string $region;

    /**
     * Repetition penalty for the entry's voice; values must be at least 1.0 and at most 2.0.
     */
    #[Optional('repetition_penalty', nullable: true)]
    public ?float $repetitionPenalty;

    /**
     * Similarity boost for the entry's voice, as in voice_settings.similarity_boost.
     */
    #[Optional('similarity_boost', nullable: true)]
    public ?float $similarityBoost;

    /**
     * Style exaggeration for the entry's voice, as in voice_settings.style.
     */
    #[Optional(nullable: true)]
    public ?float $style;

    /**
     * Stability of the entry's voice, as in voice_settings.temperature.
     */
    #[Optional(nullable: true)]
    public ?float $temperature;

    /**
     * Top-p sampling for the entry's voice; values must be greater than 0 and at most 1.0.
     */
    #[Optional('top_p', nullable: true)]
    public ?float $topP;

    /**
     * Speaker boost for the entry's voice, as in voice_settings.use_speaker_boost.
     */
    #[Optional('use_speaker_boost', nullable: true)]
    public ?bool $useSpeakerBoost;

    /**
     * The speed of the voice; unset entries inherit the parent voice_speed. Values must be greater than 0 and at most 2.0.
     */
    #[Optional('voice_speed', nullable: true)]
    public ?float $voiceSpeed;

    /**
     * `new LanguageVoice()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LanguageVoice::with(language: ..., voice: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LanguageVoice)->withLanguage(...)->withVoice(...)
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
     * @param string|Omitted|Region|value-of<Region>|null $region
     */
    public static function with(
        string $language,
        string $voice,
        string|Omitted|null $apiKeyRef = Omitted::VALUE,
        bool|Omitted|null $expressiveMode = Omitted::VALUE,
        Omitted|LanguageBoost|string|null $languageBoost = Omitted::VALUE,
        Omitted|Region|string|null $region = Omitted::VALUE,
        float|Omitted|null $repetitionPenalty = Omitted::VALUE,
        float|Omitted|null $similarityBoost = Omitted::VALUE,
        float|Omitted|null $style = Omitted::VALUE,
        float|Omitted|null $temperature = Omitted::VALUE,
        float|Omitted|null $topP = Omitted::VALUE,
        bool|Omitted|null $useSpeakerBoost = Omitted::VALUE,
        float|Omitted|null $voiceSpeed = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['language'] = $language;
        $self['voice'] = $voice;

        Omitted::VALUE !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        Omitted::VALUE !== $expressiveMode && $self['expressiveMode'] = $expressiveMode;
        Omitted::VALUE !== $languageBoost && $self['languageBoost'] = $languageBoost;
        Omitted::VALUE !== $region && $self['region'] = $region;
        Omitted::VALUE !== $repetitionPenalty && $self['repetitionPenalty'] = $repetitionPenalty;
        Omitted::VALUE !== $similarityBoost && $self['similarityBoost'] = $similarityBoost;
        Omitted::VALUE !== $style && $self['style'] = $style;
        Omitted::VALUE !== $temperature && $self['temperature'] = $temperature;
        Omitted::VALUE !== $topP && $self['topP'] = $topP;
        Omitted::VALUE !== $useSpeakerBoost && $self['useSpeakerBoost'] = $useSpeakerBoost;
        Omitted::VALUE !== $voiceSpeed && $self['voiceSpeed'] = $voiceSpeed;

        return $self;
    }

    /**
     * Two-letter ISO 639-1 code of the detected language this entry applies to (e.g. `es`). Also the synthesis language for Soniox and AssemblyAI voices.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Voice to speak with, in the same format as voice_settings.voice. Cannot use OpenAI Live, PersonaPlex, NemotronLabs VoiceChat, or Grok voices.
     */
    public function withVoice(string $voice): self
    {
        $self = clone $this;
        $self['voice'] = $voice;

        return $self;
    }

    /**
     * The `identifier` for an integration secret that refers to this entry's voice provider API key, when the entry uses a different provider key than the parent voice settings. Blank or null inherits the parent key.
     */
    public function withAPIKeyRef(?string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * Expressive Mode for the entry's voice, as in voice_settings.expressive_mode. Only supported for Telnyx Ultra and xAI voices.
     */
    public function withExpressiveMode(?bool $expressiveMode): self
    {
        $self = clone $this;
        $self['expressiveMode'] = $expressiveMode;

        return $self;
    }

    /**
     * Language boost for the entry's voice. The accepted values depend on the entry's voice (the common set below is the superset; the API rejects a value the entry's voice does not accept). Set to `auto` for automatic language detection. Dynamic variable templates are only supported on the assistant-level `voice_settings.language_boost`, not on an entry.
     *
     * The plain language names here are the common superset; the regional locales in this list are accepted only when the entry's voice is a Telnyx Ultra voice (`Telnyx.Ultra.*`), which also accepts them in `<base>-<REGION>` form (`es-MX`, `en-GB`, …), canonicalized the same way as the parent `voice_settings.language_boost`.
     *
     * @param LanguageBoost|value-of<LanguageBoost>|null $languageBoost
     */
    public function withLanguageBoost(
        LanguageBoost|string|null $languageBoost,
    ): self {
        $self = clone $this;
        $self['languageBoost'] = $languageBoost;

        return $self;
    }

    /**
     * ElevenLabs data residency stack that this entry's `api_key_ref` belongs to: `global` or a two-letter region code (e.g. `eu`). Requires the entry's own `api_key_ref`.
     *
     * @param string|Region|value-of<Region>|null $region
     */
    public function withRegion(Region|string|null $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * Repetition penalty for the entry's voice; values must be at least 1.0 and at most 2.0.
     */
    public function withRepetitionPenalty(?float $repetitionPenalty): self
    {
        $self = clone $this;
        $self['repetitionPenalty'] = $repetitionPenalty;

        return $self;
    }

    /**
     * Similarity boost for the entry's voice, as in voice_settings.similarity_boost.
     */
    public function withSimilarityBoost(?float $similarityBoost): self
    {
        $self = clone $this;
        $self['similarityBoost'] = $similarityBoost;

        return $self;
    }

    /**
     * Style exaggeration for the entry's voice, as in voice_settings.style.
     */
    public function withStyle(?float $style): self
    {
        $self = clone $this;
        $self['style'] = $style;

        return $self;
    }

    /**
     * Stability of the entry's voice, as in voice_settings.temperature.
     */
    public function withTemperature(?float $temperature): self
    {
        $self = clone $this;
        $self['temperature'] = $temperature;

        return $self;
    }

    /**
     * Top-p sampling for the entry's voice; values must be greater than 0 and at most 1.0.
     */
    public function withTopP(?float $topP): self
    {
        $self = clone $this;
        $self['topP'] = $topP;

        return $self;
    }

    /**
     * Speaker boost for the entry's voice, as in voice_settings.use_speaker_boost.
     */
    public function withUseSpeakerBoost(?bool $useSpeakerBoost): self
    {
        $self = clone $this;
        $self['useSpeakerBoost'] = $useSpeakerBoost;

        return $self;
    }

    /**
     * The speed of the voice; unset entries inherit the parent voice_speed. Values must be greater than 0 and at most 2.0.
     */
    public function withVoiceSpeed(?float $voiceSpeed): self
    {
        $self = clone $this;
        $self['voiceSpeed'] = $voiceSpeed;

        return $self;
    }
}
