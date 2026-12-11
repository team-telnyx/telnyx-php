<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type TranscriptionSettingsConfigShape = array{
 *   context?: string|null,
 *   eagerEotThreshold?: float|null,
 *   enableEndpointDetection?: bool|null,
 *   endOfTurnConfidenceThreshold?: float|null,
 *   eotThreshold?: float|null,
 *   eotTimeoutMs?: int|null,
 *   interimResults?: bool|null,
 *   keyterm?: string|null,
 *   languageHints?: list<string>|null,
 *   maxEndpointDelayMs?: int|null,
 *   maxTurnSilence?: int|null,
 *   minTurnSilence?: int|null,
 *   numerals?: bool|null,
 *   prompt?: string|null,
 *   removeDisfluencies?: bool|null,
 *   smartFormat?: bool|null,
 * }
 */
final class TranscriptionSettingsConfig implements BaseModel
{
    /** @use SdkModel<TranscriptionSettingsConfigShape> */
    use SdkModel;

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. A comma-separated list of terms to boost for recognition during transcription, for staff names, building names, or other domain-specific vocabulary. This field may be templated with [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx,{{customer_name}},VoIP`). Variables are resolved at call time before the value is sent to Soniox.
     */
    #[Optional]
    public ?string $context;

    /**
     * Available only for deepgram/flux. Confidence threshold for eager end of turn detection. Must be lower than or equal to eot_threshold. Setting this equal to eot_threshold effectively disables eager end of turn.
     */
    #[Optional('eager_eot_threshold')]
    public ?float $eagerEotThreshold;

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. When true, Soniox emits end-of-utterance events at the cadence configured by `max_endpoint_delay_ms`.
     */
    #[Optional('enable_endpoint_detection')]
    public ?bool $enableEndpointDetection;

    /**
     * @deprecated Ignored. Configure AssemblyAI turn detection with min_turn_silence and max_turn_silence instead.
     *
     * Deprecated and ignored. Accepted for backwards compatibility. AssemblyAI turn detection is configured with min_turn_silence and max_turn_silence.
     */
    #[Optional('end_of_turn_confidence_threshold')]
    public ?float $endOfTurnConfidenceThreshold;

    /**
     * Available only for deepgram/flux. Confidence required to trigger an end of turn. Higher values = more reliable turn detection but slightly increased latency.
     */
    #[Optional('eot_threshold')]
    public ?float $eotThreshold;

    /**
     * Available only for deepgram/flux. Maximum milliseconds of silence before forcing an end of turn, regardless of confidence. Telnyx passes this value to Deepgram Flux, which applies it only after it has detected the start of a turn: it caps the silence that follows speech inside that turn. It does not bound silence when no turn was detected, for example when the caller has not spoken.
     */
    #[Optional('eot_timeout_ms')]
    public ?int $eotTimeoutMs;

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. When true, Soniox streams interim (non-final) results in addition to finalized transcripts.
     */
    #[Optional('interim_results')]
    public ?bool $interimResults;

    /**
     * A comma-separated list of key terms to boost for recognition during transcription, used by Deepgram, Reson8, Speechmatics Linden 1, AssemblyAI and Fish Audio fish/transcribe-stream-2 models. Helps improve accuracy for domain-specific terminology, proper nouns, or uncommon words. At most 1000 characters in total. For assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming), also at most 100 terms of up to 50 characters each. For fish/transcribe-stream-2, the first 100 distinct terms are used, each shortened to 32 characters. This field may be templated with [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx,{{customer_name}},VoIP`). Variables are resolved at call time before the value is sent to the speech-to-text engine.
     */
    #[Optional]
    public ?string $keyterm;

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. A list of ISO 639-1 language codes (e.g. `["nl", "fr"]`) to pin recognition to multiple languages at once, overriding the single hint derived from `language`.
     *
     * @var list<string>|null $languageHints
     */
    #[Optional('language_hints', list: 'string')]
    public ?array $languageHints;

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. Maximum silence (in milliseconds) before Soniox emits an end-of-utterance event. Only honored when `enable_endpoint_detection` is true.
     */
    #[Optional('max_endpoint_delay_ms')]
    public ?int $maxEndpointDelayMs;

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Maximum duration of silence in milliseconds before forcing an end of turn.
     */
    #[Optional('max_turn_silence')]
    public ?int $maxTurnSilence;

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Minimum duration of silence in milliseconds before a turn can end. Must be less than or equal to max_turn_silence.
     */
    #[Optional('min_turn_silence')]
    public ?int $minTurnSilence;

    #[Optional]
    public ?bool $numerals;

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Context about the conversation (domain, names, terms) to improve transcription; describe the content, do not give instructions. Leave empty unless needed. At most 1750 characters.
     */
    #[Optional]
    public ?string $prompt;

    /**
     * Available only for speechmatics/linden-1. When true, filler words such as "um" and "uh" are removed from the transcript. Disfluency removal is supported only for `ar`, `cmn`, `da`, `de`, `el`, `en`, `es`, `fr`, `he`, `hi`, `hu`, `it`, `ja`, `nl`, `pl`, `pt`, and `ru`, determined by the base language (so `en-US`, `en-GB`, `en-AU`, `cmn-Hans`, and `cmn-Hant` are supported); for other languages, filler words remain in the transcript.
     */
    #[Optional('remove_disfluencies')]
    public ?bool $removeDisfluencies;

    #[Optional('smart_format')]
    public ?bool $smartFormat;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $languageHints
     */
    public static function with(
        ?string $context = null,
        ?float $eagerEotThreshold = null,
        ?bool $enableEndpointDetection = null,
        ?float $endOfTurnConfidenceThreshold = null,
        ?float $eotThreshold = null,
        ?int $eotTimeoutMs = null,
        ?bool $interimResults = null,
        ?string $keyterm = null,
        ?array $languageHints = null,
        ?int $maxEndpointDelayMs = null,
        ?int $maxTurnSilence = null,
        ?int $minTurnSilence = null,
        ?bool $numerals = null,
        ?string $prompt = null,
        ?bool $removeDisfluencies = null,
        ?bool $smartFormat = null,
    ): self {
        $self = new self;

        null !== $context && $self['context'] = $context;
        null !== $eagerEotThreshold && $self['eagerEotThreshold'] = $eagerEotThreshold;
        null !== $enableEndpointDetection && $self['enableEndpointDetection'] = $enableEndpointDetection;
        null !== $endOfTurnConfidenceThreshold && $self['endOfTurnConfidenceThreshold'] = $endOfTurnConfidenceThreshold;
        null !== $eotThreshold && $self['eotThreshold'] = $eotThreshold;
        null !== $eotTimeoutMs && $self['eotTimeoutMs'] = $eotTimeoutMs;
        null !== $interimResults && $self['interimResults'] = $interimResults;
        null !== $keyterm && $self['keyterm'] = $keyterm;
        null !== $languageHints && $self['languageHints'] = $languageHints;
        null !== $maxEndpointDelayMs && $self['maxEndpointDelayMs'] = $maxEndpointDelayMs;
        null !== $maxTurnSilence && $self['maxTurnSilence'] = $maxTurnSilence;
        null !== $minTurnSilence && $self['minTurnSilence'] = $minTurnSilence;
        null !== $numerals && $self['numerals'] = $numerals;
        null !== $prompt && $self['prompt'] = $prompt;
        null !== $removeDisfluencies && $self['removeDisfluencies'] = $removeDisfluencies;
        null !== $smartFormat && $self['smartFormat'] = $smartFormat;

        return $self;
    }

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. A comma-separated list of terms to boost for recognition during transcription, for staff names, building names, or other domain-specific vocabulary. This field may be templated with [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx,{{customer_name}},VoIP`). Variables are resolved at call time before the value is sent to Soniox.
     */
    public function withContext(string $context): self
    {
        $self = clone $this;
        $self['context'] = $context;

        return $self;
    }

    /**
     * Available only for deepgram/flux. Confidence threshold for eager end of turn detection. Must be lower than or equal to eot_threshold. Setting this equal to eot_threshold effectively disables eager end of turn.
     */
    public function withEagerEotThreshold(float $eagerEotThreshold): self
    {
        $self = clone $this;
        $self['eagerEotThreshold'] = $eagerEotThreshold;

        return $self;
    }

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. When true, Soniox emits end-of-utterance events at the cadence configured by `max_endpoint_delay_ms`.
     */
    public function withEnableEndpointDetection(
        bool $enableEndpointDetection
    ): self {
        $self = clone $this;
        $self['enableEndpointDetection'] = $enableEndpointDetection;

        return $self;
    }

    /**
     * Deprecated and ignored. Accepted for backwards compatibility. AssemblyAI turn detection is configured with min_turn_silence and max_turn_silence.
     */
    public function withEndOfTurnConfidenceThreshold(
        float $endOfTurnConfidenceThreshold
    ): self {
        $self = clone $this;
        $self['endOfTurnConfidenceThreshold'] = $endOfTurnConfidenceThreshold;

        return $self;
    }

    /**
     * Available only for deepgram/flux. Confidence required to trigger an end of turn. Higher values = more reliable turn detection but slightly increased latency.
     */
    public function withEotThreshold(float $eotThreshold): self
    {
        $self = clone $this;
        $self['eotThreshold'] = $eotThreshold;

        return $self;
    }

    /**
     * Available only for deepgram/flux. Maximum milliseconds of silence before forcing an end of turn, regardless of confidence. Telnyx passes this value to Deepgram Flux, which applies it only after it has detected the start of a turn: it caps the silence that follows speech inside that turn. It does not bound silence when no turn was detected, for example when the caller has not spoken.
     */
    public function withEotTimeoutMs(int $eotTimeoutMs): self
    {
        $self = clone $this;
        $self['eotTimeoutMs'] = $eotTimeoutMs;

        return $self;
    }

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. When true, Soniox streams interim (non-final) results in addition to finalized transcripts.
     */
    public function withInterimResults(bool $interimResults): self
    {
        $self = clone $this;
        $self['interimResults'] = $interimResults;

        return $self;
    }

    /**
     * A comma-separated list of key terms to boost for recognition during transcription, used by Deepgram, Reson8, Speechmatics Linden 1, AssemblyAI and Fish Audio fish/transcribe-stream-2 models. Helps improve accuracy for domain-specific terminology, proper nouns, or uncommon words. At most 1000 characters in total. For assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming), also at most 100 terms of up to 50 characters each. For fish/transcribe-stream-2, the first 100 distinct terms are used, each shortened to 32 characters. This field may be templated with [dynamic variables](https://developers.telnyx.com/docs/inference/ai-assistants/dynamic-variables) using mustache syntax (e.g. `Telnyx,{{customer_name}},VoIP`). Variables are resolved at call time before the value is sent to the speech-to-text engine.
     */
    public function withKeyterm(string $keyterm): self
    {
        $self = clone $this;
        $self['keyterm'] = $keyterm;

        return $self;
    }

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. A list of ISO 639-1 language codes (e.g. `["nl", "fr"]`) to pin recognition to multiple languages at once, overriding the single hint derived from `language`.
     *
     * @param list<string> $languageHints
     */
    public function withLanguageHints(array $languageHints): self
    {
        $self = clone $this;
        $self['languageHints'] = $languageHints;

        return $self;
    }

    /**
     * Available only for soniox/stt-rt-v4, soniox/stt-rt-v5, and soniox/stt-rt-v6. Maximum silence (in milliseconds) before Soniox emits an end-of-utterance event. Only honored when `enable_endpoint_detection` is true.
     */
    public function withMaxEndpointDelayMs(int $maxEndpointDelayMs): self
    {
        $self = clone $this;
        $self['maxEndpointDelayMs'] = $maxEndpointDelayMs;

        return $self;
    }

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Maximum duration of silence in milliseconds before forcing an end of turn.
     */
    public function withMaxTurnSilence(int $maxTurnSilence): self
    {
        $self = clone $this;
        $self['maxTurnSilence'] = $maxTurnSilence;

        return $self;
    }

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Minimum duration of silence in milliseconds before a turn can end. Must be less than or equal to max_turn_silence.
     */
    public function withMinTurnSilence(int $minTurnSilence): self
    {
        $self = clone $this;
        $self['minTurnSilence'] = $minTurnSilence;

        return $self;
    }

    public function withNumerals(bool $numerals): self
    {
        $self = clone $this;
        $self['numerals'] = $numerals;

        return $self;
    }

    /**
     * Available only for assemblyai/stt-3-7-realtime-agent (and its legacy aliases assemblyai/universal-3-6-pro, assemblyai/universal-3-5-pro, and assemblyai/universal-streaming). Context about the conversation (domain, names, terms) to improve transcription; describe the content, do not give instructions. Leave empty unless needed. At most 1750 characters.
     */
    public function withPrompt(string $prompt): self
    {
        $self = clone $this;
        $self['prompt'] = $prompt;

        return $self;
    }

    /**
     * Available only for speechmatics/linden-1. When true, filler words such as "um" and "uh" are removed from the transcript. Disfluency removal is supported only for `ar`, `cmn`, `da`, `de`, `el`, `en`, `es`, `fr`, `he`, `hi`, `hu`, `it`, `ja`, `nl`, `pl`, `pt`, and `ru`, determined by the base language (so `en-US`, `en-GB`, `en-AU`, `cmn-Hans`, and `cmn-Hant` are supported); for other languages, filler words remain in the transcript.
     */
    public function withRemoveDisfluencies(bool $removeDisfluencies): self
    {
        $self = clone $this;
        $self['removeDisfluencies'] = $removeDisfluencies;

        return $self;
    }

    public function withSmartFormat(bool $smartFormat): self
    {
        $self = clone $this;
        $self['smartFormat'] = $smartFormat;

        return $self;
    }
}
