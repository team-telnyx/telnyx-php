<?php

declare(strict_types=1);

namespace Telnyx\AI\Audio;

use Telnyx\AI\Audio\AudioTranscribeResponse\Segment;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Response fields vary by model. `distil-whisper/distil-large-v2` returns `text`, `duration`, and `segments` in `verbose_json` mode. `openai/whisper-large-v3-turbo` returns `text` only. The `deepgram/*` models return `text` and, depending on `model_config`, may include `words` with per-word timestamps and speaker labels. The Parakeet models (`nvidia/parakeet-v3`, `omi-health/omi-med-stt-v1`) return `text` only; with `diarize`, in `verbose_json` mode, they also return `duration` and one segment per speaker turn with `words` and speaker labels. `reson8/prerecorded` returns `text` and, in `verbose_json` mode, `duration` and `segments` with `words`; with `diarize`, one segment per speaker turn with speaker labels. `fish/transcribe-2-pro` returns the same shape as `reson8/prerecorded`.
 *
 * @phpstan-import-type SegmentShape from \Telnyx\AI\Audio\AudioTranscribeResponse\Segment
 * @phpstan-import-type AudioTranscriptionResponseWordShape from \Telnyx\AI\Audio\AudioTranscriptionResponseWord
 *
 * @phpstan-type AudioTranscribeResponseShape = array{
 *   text: string,
 *   duration?: float|null,
 *   segments?: list<Segment|SegmentShape>|null,
 *   words?: list<AudioTranscriptionResponseWord|AudioTranscriptionResponseWordShape>|null,
 * }
 */
final class AudioTranscribeResponse implements BaseModel
{
    /** @use SdkModel<AudioTranscribeResponseShape> */
    use SdkModel;

    /**
     * The transcribed text for the audio file.
     */
    #[Required]
    public string $text;

    /**
     * The duration of the audio file in seconds. Returned by `distil-whisper/distil-large-v2`, the `deepgram/*` models, `reson8/prerecorded`, and `fish/transcribe-2-pro` when `response_format` is `verbose_json`. Not returned by `openai/whisper-large-v3-turbo`.
     */
    #[Optional]
    public ?float $duration;

    /**
     * Segments of the transcribed text and their corresponding details. Returned by `distil-whisper/distil-large-v2`, the `deepgram/*` models, `reson8/prerecorded`, `fish/transcribe-2-pro`, and the Parakeet models with `diarize` when `response_format` is `verbose_json`; Deepgram, `reson8/prerecorded`, `fish/transcribe-2-pro`, and Parakeet segments also carry nested `words`, and `speakers` when diarized. Not returned by `openai/whisper-large-v3-turbo`.
     *
     * @var list<Segment>|null $segments
     */
    #[Optional(list: Segment::class)]
    public ?array $segments;

    /**
     * Word-level timestamps and optional speaker labels. Only returned by the `deepgram/*` models when word-level output is enabled via `model_config`.
     *
     * @var list<AudioTranscriptionResponseWord>|null $words
     */
    #[Optional(list: AudioTranscriptionResponseWord::class)]
    public ?array $words;

    /**
     * `new AudioTranscribeResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AudioTranscribeResponse::with(text: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AudioTranscribeResponse)->withText(...)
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
     * @param list<Segment|SegmentShape>|null $segments
     * @param list<AudioTranscriptionResponseWord|AudioTranscriptionResponseWordShape>|null $words
     */
    public static function with(
        string $text,
        ?float $duration = null,
        ?array $segments = null,
        ?array $words = null,
    ): self {
        $self = new self;

        $self['text'] = $text;

        null !== $duration && $self['duration'] = $duration;
        null !== $segments && $self['segments'] = $segments;
        null !== $words && $self['words'] = $words;

        return $self;
    }

    /**
     * The transcribed text for the audio file.
     */
    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * The duration of the audio file in seconds. Returned by `distil-whisper/distil-large-v2`, the `deepgram/*` models, `reson8/prerecorded`, and `fish/transcribe-2-pro` when `response_format` is `verbose_json`. Not returned by `openai/whisper-large-v3-turbo`.
     */
    public function withDuration(float $duration): self
    {
        $self = clone $this;
        $self['duration'] = $duration;

        return $self;
    }

    /**
     * Segments of the transcribed text and their corresponding details. Returned by `distil-whisper/distil-large-v2`, the `deepgram/*` models, `reson8/prerecorded`, `fish/transcribe-2-pro`, and the Parakeet models with `diarize` when `response_format` is `verbose_json`; Deepgram, `reson8/prerecorded`, `fish/transcribe-2-pro`, and Parakeet segments also carry nested `words`, and `speakers` when diarized. Not returned by `openai/whisper-large-v3-turbo`.
     *
     * @param list<Segment|SegmentShape> $segments
     */
    public function withSegments(array $segments): self
    {
        $self = clone $this;
        $self['segments'] = $segments;

        return $self;
    }

    /**
     * Word-level timestamps and optional speaker labels. Only returned by the `deepgram/*` models when word-level output is enabled via `model_config`.
     *
     * @param list<AudioTranscriptionResponseWord|AudioTranscriptionResponseWordShape> $words
     */
    public function withWords(array $words): self
    {
        $self = clone $this;
        $self['words'] = $words;

        return $self;
    }
}
