<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig;

use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxMultiConfig\Language;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxMultiConfig\TranscriptionEngine;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxMultiConfig\TranscriptionModel;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deepgram Flux multilingual, a conversational speech recognition model with built-in end-of-turn detection. `smart_format`, `utterance_end_ms`, `hints` and `keywords_boosting` do not apply to Flux.
 *
 * @phpstan-type DeepgramFluxMultiConfigShape = array{
 *   transcriptionEngine: TranscriptionEngine|value-of<TranscriptionEngine>,
 *   transcriptionModel: TranscriptionModel|value-of<TranscriptionModel>,
 *   interimResults?: bool|null,
 *   keyterms?: list<string>|null,
 *   language?: null|Language|value-of<Language>,
 * }
 */
final class DeepgramFluxMultiConfig implements BaseModel
{
    /** @use SdkModel<DeepgramFluxMultiConfigShape> */
    use SdkModel;

    /** @var value-of<TranscriptionEngine> $transcriptionEngine */
    #[Required('transcription_engine', enum: TranscriptionEngine::class)]
    public string $transcriptionEngine;

    /** @var value-of<TranscriptionModel> $transcriptionModel */
    #[Required('transcription_model', enum: TranscriptionModel::class)]
    public string $transcriptionModel;

    /**
     * Whether to send also interim results. If set to false, only final results will be sent.
     */
    #[Optional('interim_results')]
    public ?bool $interimResults;

    /**
     * Keyterm prompting. Up to 100 domain-specific terms or brand names to bias recognition toward. Supported on Nova-3 and Flux models (`deepgram/nova-3`, `deepgram/nova-3-medical`, `deepgram/flux`, `deepgram/flux-multi`); use `hints` on Nova-2.
     *
     * @var list<string>|null $keyterms
     */
    #[Optional(list: 'string')]
    public ?array $keyterms;

    /**
     * Language to transcribe. Flux-multi uses the language as a hint; `auto` lets Flux detect the language.
     *
     * @var value-of<Language>|null $language
     */
    #[Optional(enum: Language::class)]
    public ?string $language;

    /**
     * `new DeepgramFluxMultiConfig()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeepgramFluxMultiConfig::with(transcriptionEngine: ..., transcriptionModel: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeepgramFluxMultiConfig)
     *   ->withTranscriptionEngine(...)
     *   ->withTranscriptionModel(...)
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
     * @param TranscriptionEngine|value-of<TranscriptionEngine> $transcriptionEngine
     * @param TranscriptionModel|value-of<TranscriptionModel> $transcriptionModel
     * @param list<string>|null $keyterms
     * @param Language|value-of<Language>|null $language
     */
    public static function with(
        TranscriptionEngine|string $transcriptionEngine,
        TranscriptionModel|string $transcriptionModel,
        ?bool $interimResults = null,
        ?array $keyterms = null,
        Language|string|null $language = null,
    ): self {
        $self = new self;

        $self['transcriptionEngine'] = $transcriptionEngine;
        $self['transcriptionModel'] = $transcriptionModel;

        null !== $interimResults && $self['interimResults'] = $interimResults;
        null !== $keyterms && $self['keyterms'] = $keyterms;
        null !== $language && $self['language'] = $language;

        return $self;
    }

    /**
     * @param TranscriptionEngine|value-of<TranscriptionEngine> $transcriptionEngine
     */
    public function withTranscriptionEngine(
        TranscriptionEngine|string $transcriptionEngine
    ): self {
        $self = clone $this;
        $self['transcriptionEngine'] = $transcriptionEngine;

        return $self;
    }

    /**
     * @param TranscriptionModel|value-of<TranscriptionModel> $transcriptionModel
     */
    public function withTranscriptionModel(
        TranscriptionModel|string $transcriptionModel
    ): self {
        $self = clone $this;
        $self['transcriptionModel'] = $transcriptionModel;

        return $self;
    }

    /**
     * Whether to send also interim results. If set to false, only final results will be sent.
     */
    public function withInterimResults(bool $interimResults): self
    {
        $self = clone $this;
        $self['interimResults'] = $interimResults;

        return $self;
    }

    /**
     * Keyterm prompting. Up to 100 domain-specific terms or brand names to bias recognition toward. Supported on Nova-3 and Flux models (`deepgram/nova-3`, `deepgram/nova-3-medical`, `deepgram/flux`, `deepgram/flux-multi`); use `hints` on Nova-2.
     *
     * @param list<string> $keyterms
     */
    public function withKeyterms(array $keyterms): self
    {
        $self = clone $this;
        $self['keyterms'] = $keyterms;

        return $self;
    }

    /**
     * Language to transcribe. Flux-multi uses the language as a hint; `auto` lets Flux detect the language.
     *
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }
}
