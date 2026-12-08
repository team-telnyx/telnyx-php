<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions;

use Telnyx\Calls\Actions\TranscriptionEngineFishAudioConfig\TranscriptionEngine;
use Telnyx\Calls\Actions\TranscriptionEngineFishAudioConfig\TranscriptionModel;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type TranscriptionEngineFishAudioConfigShape = array{
 *   keyterms?: list<string>|null,
 *   language?: string|null,
 *   transcriptionEngine?: null|TranscriptionEngine|value-of<TranscriptionEngine>,
 *   transcriptionModel?: null|TranscriptionModel|value-of<TranscriptionModel>,
 * }
 */
final class TranscriptionEngineFishAudioConfig implements BaseModel
{
    /** @use SdkModel<TranscriptionEngineFishAudioConfigShape> */
    use SdkModel;

    /**
     * Key terms to boost during recognition, such as product names or acronyms. At most 12 terms of at most 32 bytes each (UTF-8); more terms, or a longer term, return 422.
     *
     * @var list<string>|null $keyterms
     */
    #[Optional(list: 'string')]
    public ?array $keyterms;

    /**
     * The language of the audio to be transcribed: `auto` (the default, also applied when `language` is omitted) or one of `ar`, `cs`, `da`, `de`, `el`, `en`, `es`, `fa`, `fi`, `fr`, `hi`, `hu`, `id`, `it`, `ja`, `ko`, `mk`, `ms`, `nl`, `pl`, `pt`, `ro`, `ru`, `sv`, `th`, `tl`, `tr`, `vi`, `zh`. A regional tag is reduced to its base code (`en-US` becomes `en`, `es-ES` becomes `es`), and `fil` or `fil-PH` becomes `tl`. Any other value returns 422. Fish Audio detects the language of each turn and takes no language hint, so a code does not change recognition.
     */
    #[Optional]
    public ?string $language;

    /**
     * Engine identifier for Fish Audio transcription service.
     *
     * @var value-of<TranscriptionEngine>|null $transcriptionEngine
     */
    #[Optional('transcription_engine', enum: TranscriptionEngine::class)]
    public ?string $transcriptionEngine;

    /**
     * The model to use for transcription. `fish/transcribe-stream-2` is a vendor-hosted streaming model that delivers transcripts per turn of speech.
     *
     * @var value-of<TranscriptionModel>|null $transcriptionModel
     */
    #[Optional('transcription_model', enum: TranscriptionModel::class)]
    public ?string $transcriptionModel;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $keyterms
     * @param TranscriptionEngine|value-of<TranscriptionEngine>|null $transcriptionEngine
     * @param TranscriptionModel|value-of<TranscriptionModel>|null $transcriptionModel
     */
    public static function with(
        ?array $keyterms = null,
        ?string $language = null,
        TranscriptionEngine|string|null $transcriptionEngine = null,
        TranscriptionModel|string|null $transcriptionModel = null,
    ): self {
        $self = new self;

        null !== $keyterms && $self['keyterms'] = $keyterms;
        null !== $language && $self['language'] = $language;
        null !== $transcriptionEngine && $self['transcriptionEngine'] = $transcriptionEngine;
        null !== $transcriptionModel && $self['transcriptionModel'] = $transcriptionModel;

        return $self;
    }

    /**
     * Key terms to boost during recognition, such as product names or acronyms. At most 12 terms of at most 32 bytes each (UTF-8); more terms, or a longer term, return 422.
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
     * The language of the audio to be transcribed: `auto` (the default, also applied when `language` is omitted) or one of `ar`, `cs`, `da`, `de`, `el`, `en`, `es`, `fa`, `fi`, `fr`, `hi`, `hu`, `id`, `it`, `ja`, `ko`, `mk`, `ms`, `nl`, `pl`, `pt`, `ro`, `ru`, `sv`, `th`, `tl`, `tr`, `vi`, `zh`. A regional tag is reduced to its base code (`en-US` becomes `en`, `es-ES` becomes `es`), and `fil` or `fil-PH` becomes `tl`. Any other value returns 422. Fish Audio detects the language of each turn and takes no language hint, so a code does not change recognition.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Engine identifier for Fish Audio transcription service.
     *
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
     * The model to use for transcription. `fish/transcribe-stream-2` is a vendor-hosted streaming model that delivers transcripts per turn of speech.
     *
     * @param TranscriptionModel|value-of<TranscriptionModel> $transcriptionModel
     */
    public function withTranscriptionModel(
        TranscriptionModel|string $transcriptionModel
    ): self {
        $self = clone $this;
        $self['transcriptionModel'] = $transcriptionModel;

        return $self;
    }
}
