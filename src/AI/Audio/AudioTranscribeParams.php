<?php

declare(strict_types=1);

namespace Telnyx\AI\Audio;

use Telnyx\AI\Audio\AudioTranscribeParams\Model;
use Telnyx\AI\Audio\AudioTranscribeParams\ResponseFormat;
use Telnyx\AI\Audio\AudioTranscribeParams\TimestampGranularities;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\FileParam;

/**
 * Transcribe speech to text. This endpoint is consistent with the [OpenAI Transcription API](https://platform.openai.com/docs/api-reference/audio/createTranscription) and may be used with the OpenAI JS or Python SDK.
 *
 * @see Telnyx\Services\AI\AudioService::transcribe()
 *
 * @phpstan-type AudioTranscribeParamsShape = array{
 *   model: Model|value-of<Model>,
 *   file?: string|null|FileParam,
 *   fileURL?: string|null,
 *   language?: string|null,
 *   modelConfig?: array<string,mixed>|null,
 *   responseFormat?: null|ResponseFormat|value-of<ResponseFormat>,
 *   timestampGranularities?: null|TimestampGranularities|value-of<TimestampGranularities>,
 * }
 */
final class AudioTranscribeParams implements BaseModel
{
    /** @use SdkModel<AudioTranscribeParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * ID of the model to use. `distil-whisper/distil-large-v2` is lower latency but English-only. `openai/whisper-large-v3-turbo` is multi-lingual but slightly higher latency. The `deepgram/*` models only accept mp3, wav, and webm files: `deepgram/nova-3` covers ~49 languages plus `multi` and `deepgram/nova-2` covers ~33, while the `-medical` variants are tuned for clinical vocabulary and accept English only (`en` and its regional variants, e.g. `en-US`, `en-GB`). `nvidia/parakeet-v3` is multilingual with automatic language detection; `omi-health/omi-med-stt-v1` is a medical model, English only. `reson8/prerecorded` covers 10 languages, returns word timestamps, and labels speakers via `model_config`. `fish/transcribe-2-pro` (Fish Audio) covers 29 languages with automatic language detection, takes recordings up to 60 minutes long (not raw `pcm` files), returns word timestamps, and labels speakers via `model_config`.
     *
     * @var value-of<Model> $model
     */
    #[Required(enum: Model::class)]
    public string $model;

    /**
     * The audio file object to transcribe, in one of these formats: flac, mp3, mp4, mpeg, mpga, m4a, oga, ogg, wav, or webm. File uploads are limited to 100 MB. Cannot be used together with `file_url`. Note: the `deepgram/*` models only support mp3, wav, and webm formats.
     */
    #[Optional]
    public ?string $file;

    /**
     * Link to audio file in one of these formats: flac, mp3, mp4, mpeg, mpga, m4a, oga, ogg, wav, or webm. Support for hosted files is limited to 100MB. Cannot be used together with `file`. Note: the `deepgram/*` models only support mp3, wav, and webm formats.
     */
    #[Optional('file_url')]
    public ?string $fileURL;

    /**
     * The language of the audio to be transcribed. `deepgram/nova-3` supports ~49 languages plus `multi`, and `deepgram/nova-2` supports ~33 plus `multi`; the `-medical` variants are English only (`en` and its regional variants, e.g. `en-US`, `en-GB`). Deepgram models validate on the base language and forward the full tag, so regional variants such as `de-CH` and `pt-BR` are accepted where the base language is supported; an unsupported language returns a 400. For `openai/whisper-large-v3-turbo`, supports multiple languages. `distil-whisper/distil-large-v2` does not support language parameter. `nvidia/parakeet-v3` detects the language automatically; `omi-health/omi-med-stt-v1` is English only. `reson8/prerecorded` accepts `nl`, `en`, `fr`, `fy`, `de`, `it`, `pl`, `pt`, `es` and `sv` (regional variants are transcribed as the base language) and detects the language when it is omitted. `fish/transcribe-2-pro` accepts `ar`, `cs`, `da`, `de`, `el`, `en`, `es`, `fa`, `fi`, `fr`, `hi`, `hu`, `id`, `it`, `ja`, `ko`, `mk`, `ms`, `nl`, `pl`, `pt`, `ro`, `ru`, `sv`, `th`, `tl`, `tr`, `vi`, `zh` (regional variants are sent as the base language) and detects the language when it is omitted or `auto`.
     */
    #[Optional]
    public ?string $language;

    /**
     * Additional model-specific configuration parameters. Only allowed with the `deepgram/*` models, `reson8/prerecorded`, `fish/transcribe-2-pro`, and the Parakeet models (`nvidia/parakeet-v3`, `omi-health/omi-med-stt-v1`). Sent as a JSON string in multipart requests; for the `deepgram/*` models it is passed through to Deepgram as query parameters, while `reson8/prerecorded` accepts only `diarize` (speaker labels) and `max_speakers` (1 to 8), the Parakeet models take the same two options, and `fish/transcribe-2-pro` accepts only `diarize` (speaker labels, default `false`) and `max_speakers` (1 or more, requires `diarize`). Any other model with `model_config` returns 400. Can include Deepgram-specific options such as `smart_format`, `punctuate`, `diarize` (speaker labels), `multichannel` (transcribe each channel independently; billed duration is file duration multiplied by the number of channels), `utterances`, `numerals`, and `language`. If `language` is provided both as a top-level parameter and in `model_config`, the top-level parameter takes precedence.
     *
     * @var array<string,mixed>|null $modelConfig
     */
    #[Optional('model_config', map: 'mixed')]
    public ?array $modelConfig;

    /**
     * The format of the transcript output. Use `verbose_json` to take advantage of timestamps.
     *
     * @var value-of<ResponseFormat>|null $responseFormat
     */
    #[Optional('response_format', enum: ResponseFormat::class)]
    public ?string $responseFormat;

    /**
     * The timestamp granularities to populate for this transcription. `response_format` must be set verbose_json to use timestamp granularities. Currently `segment` is supported.
     *
     * @var value-of<TimestampGranularities>|null $timestampGranularities
     */
    #[Optional('timestamp_granularities[]', enum: TimestampGranularities::class)]
    public ?string $timestampGranularities;

    /**
     * `new AudioTranscribeParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AudioTranscribeParams::with(model: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AudioTranscribeParams)->withModel(...)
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
     * @param Model|value-of<Model> $model
     * @param array<string,mixed>|null $modelConfig
     * @param ResponseFormat|value-of<ResponseFormat>|null $responseFormat
     * @param TimestampGranularities|value-of<TimestampGranularities>|null $timestampGranularities
     */
    public static function with(
        Model|string $model = 'distil-whisper/distil-large-v2',
        string|FileParam|null $file = null,
        ?string $fileURL = null,
        ?string $language = null,
        ?array $modelConfig = null,
        ResponseFormat|string|null $responseFormat = null,
        TimestampGranularities|string|null $timestampGranularities = null,
    ): self {
        $self = new self;

        $self['model'] = $model;

        null !== $file && $self['file'] = $file;
        null !== $fileURL && $self['fileURL'] = $fileURL;
        null !== $language && $self['language'] = $language;
        null !== $modelConfig && $self['modelConfig'] = $modelConfig;
        null !== $responseFormat && $self['responseFormat'] = $responseFormat;
        null !== $timestampGranularities && $self['timestampGranularities'] = $timestampGranularities;

        return $self;
    }

    /**
     * ID of the model to use. `distil-whisper/distil-large-v2` is lower latency but English-only. `openai/whisper-large-v3-turbo` is multi-lingual but slightly higher latency. The `deepgram/*` models only accept mp3, wav, and webm files: `deepgram/nova-3` covers ~49 languages plus `multi` and `deepgram/nova-2` covers ~33, while the `-medical` variants are tuned for clinical vocabulary and accept English only (`en` and its regional variants, e.g. `en-US`, `en-GB`). `nvidia/parakeet-v3` is multilingual with automatic language detection; `omi-health/omi-med-stt-v1` is a medical model, English only. `reson8/prerecorded` covers 10 languages, returns word timestamps, and labels speakers via `model_config`. `fish/transcribe-2-pro` (Fish Audio) covers 29 languages with automatic language detection, takes recordings up to 60 minutes long (not raw `pcm` files), returns word timestamps, and labels speakers via `model_config`.
     *
     * @param Model|value-of<Model> $model
     */
    public function withModel(Model|string $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * The audio file object to transcribe, in one of these formats: flac, mp3, mp4, mpeg, mpga, m4a, oga, ogg, wav, or webm. File uploads are limited to 100 MB. Cannot be used together with `file_url`. Note: the `deepgram/*` models only support mp3, wav, and webm formats.
     */
    public function withFile(string|FileParam $file): self
    {
        $self = clone $this;
        $self['file'] = $file;

        return $self;
    }

    /**
     * Link to audio file in one of these formats: flac, mp3, mp4, mpeg, mpga, m4a, oga, ogg, wav, or webm. Support for hosted files is limited to 100MB. Cannot be used together with `file`. Note: the `deepgram/*` models only support mp3, wav, and webm formats.
     */
    public function withFileURL(string $fileURL): self
    {
        $self = clone $this;
        $self['fileURL'] = $fileURL;

        return $self;
    }

    /**
     * The language of the audio to be transcribed. `deepgram/nova-3` supports ~49 languages plus `multi`, and `deepgram/nova-2` supports ~33 plus `multi`; the `-medical` variants are English only (`en` and its regional variants, e.g. `en-US`, `en-GB`). Deepgram models validate on the base language and forward the full tag, so regional variants such as `de-CH` and `pt-BR` are accepted where the base language is supported; an unsupported language returns a 400. For `openai/whisper-large-v3-turbo`, supports multiple languages. `distil-whisper/distil-large-v2` does not support language parameter. `nvidia/parakeet-v3` detects the language automatically; `omi-health/omi-med-stt-v1` is English only. `reson8/prerecorded` accepts `nl`, `en`, `fr`, `fy`, `de`, `it`, `pl`, `pt`, `es` and `sv` (regional variants are transcribed as the base language) and detects the language when it is omitted. `fish/transcribe-2-pro` accepts `ar`, `cs`, `da`, `de`, `el`, `en`, `es`, `fa`, `fi`, `fr`, `hi`, `hu`, `id`, `it`, `ja`, `ko`, `mk`, `ms`, `nl`, `pl`, `pt`, `ro`, `ru`, `sv`, `th`, `tl`, `tr`, `vi`, `zh` (regional variants are sent as the base language) and detects the language when it is omitted or `auto`.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Additional model-specific configuration parameters. Only allowed with the `deepgram/*` models, `reson8/prerecorded`, `fish/transcribe-2-pro`, and the Parakeet models (`nvidia/parakeet-v3`, `omi-health/omi-med-stt-v1`). Sent as a JSON string in multipart requests; for the `deepgram/*` models it is passed through to Deepgram as query parameters, while `reson8/prerecorded` accepts only `diarize` (speaker labels) and `max_speakers` (1 to 8), the Parakeet models take the same two options, and `fish/transcribe-2-pro` accepts only `diarize` (speaker labels, default `false`) and `max_speakers` (1 or more, requires `diarize`). Any other model with `model_config` returns 400. Can include Deepgram-specific options such as `smart_format`, `punctuate`, `diarize` (speaker labels), `multichannel` (transcribe each channel independently; billed duration is file duration multiplied by the number of channels), `utterances`, `numerals`, and `language`. If `language` is provided both as a top-level parameter and in `model_config`, the top-level parameter takes precedence.
     *
     * @param array<string,mixed> $modelConfig
     */
    public function withModelConfig(array $modelConfig): self
    {
        $self = clone $this;
        $self['modelConfig'] = $modelConfig;

        return $self;
    }

    /**
     * The format of the transcript output. Use `verbose_json` to take advantage of timestamps.
     *
     * @param ResponseFormat|value-of<ResponseFormat> $responseFormat
     */
    public function withResponseFormat(
        ResponseFormat|string $responseFormat
    ): self {
        $self = clone $this;
        $self['responseFormat'] = $responseFormat;

        return $self;
    }

    /**
     * The timestamp granularities to populate for this transcription. `response_format` must be set verbose_json to use timestamp granularities. Currently `segment` is supported.
     *
     * @param TimestampGranularities|value-of<TimestampGranularities> $timestampGranularities
     */
    public function withTimestampGranularities(
        TimestampGranularities|string $timestampGranularities
    ): self {
        $self = clone $this;
        $self['timestampGranularities'] = $timestampGranularities;

        return $self;
    }
}
