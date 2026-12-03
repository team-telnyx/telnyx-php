<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\SpeechToText\SpeechToTextListProvidersParams\Provider;
use Telnyx\SpeechToText\SpeechToTextListProvidersResponse;
use Telnyx\SpeechToText\SpeechToTextRetrieveTranscriptionParams\InputFormat;
use Telnyx\SpeechToText\SpeechToTextRetrieveTranscriptionParams\Model;
use Telnyx\SpeechToText\SpeechToTextRetrieveTranscriptionParams\TranscriptionEngine;
use Telnyx\SpeechToText\SttServiceType;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SpeechToTextContract
{
    /**
     * @api
     *
     * @param string|Provider|value-of<Provider> $provider Filter to entries for a specific STT provider: a built-in provider, or the name of a community STT engine your organization can use. The built-in values mirror the providers advertised across the speech-to-text spec (including `google` and `telnyx`, which are accepted as WebSocket transcription engines). A provider that has no models currently registered for any service type, or a name that matches no engine you can use, returns an empty `data` array rather than an error.
     * @param SttServiceType|value-of<SttServiceType> $serviceType Filter to entries that support the given service type. For backward compatibility with the values that briefly shipped before the product-aligned rename, the legacy aliases `file_transcription`, `in_call_transcription`, and `ai_assistant_transcription` are silently accepted and normalized to `file_based`, `in_call`, and `ai_assistant` respectively. The response always emits the canonical (post-rename) values.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProviders(
        Provider|string|null $provider = null,
        SttServiceType|string|null $serviceType = null,
        RequestOptions|array|null $requestOptions = null,
    ): SpeechToTextListProvidersResponse;

    /**
     * @api
     *
     * @param InputFormat|value-of<InputFormat> $inputFormat The format of input audio stream. Supported formats vary by engine and model; `mulaw` and `alaw` are raw telephony encodings and need `sample_rate`. See [Audio formats](https://developers.telnyx.com/docs/voice/stt/websocket-streaming/parameters/audio-formats).
     * @param TranscriptionEngine|value-of<TranscriptionEngine> $transcriptionEngine the transcription engine to use for processing the audio stream
     * @param int $endpointing Silence duration (in milliseconds) that triggers end-of-speech detection. When set, the engine uses this value to determine when a speaker has stopped talking. Supported by `xAI`, `Deepgram`, `Google`, `Speechmatics` (`speechmatics/standard` only; `speechmatics/linden-1` uses fixed service-side voice activity detection and ignores it), and `Soniox`. `Soniox` accepts values between 500 and 3000. Other engines may not support this parameter.
     * @param bool $interimResults whether to receive interim transcription results
     * @param string $keyterm A key term to boost in the transcription. The engine will be more likely to recognize this term. Can be specified multiple times for multiple terms.
     * @param string $keywords Comma-separated list of keywords to boost in the transcription. The engine will prioritize recognition of these words.
     * @param string $language The language spoken in the audio stream. For `cohere/ar-stt`, this must be `ar` or `en` — unlike other engines, Cohere does not auto-detect the language, and rejects unsupported values including `auto`; omitting it defaults to `ar`. For `speechmatics/linden-1`, omitting it defaults to `en`; `auto`, `auto_beta`, `multi`, or a language outside its supported list is rejected when the connection is established. `speechmatics/linden-1` also accepts `en-US`, `en-GB`, `en-AU`, `cmn-Hans`, and `cmn-Hant`, which select the spelling or script variant (`en` alone uses the default spelling).
     * @param Model|value-of<Model> $model the specific model to use within the selected transcription engine
     * @param string $redact Enable redaction of sensitive information (e.g., PCI data, SSN) from transcription results. Supported values depend on the transcription engine.
     * @param int $sampleRate Audio sample rate in Hz. Required when `input_format` is a raw encoding (`linear16`, `linear32`) — those formats carry no header metadata. Ignored for container formats (`mp3`, `wav`), which self-describe their rate. `speechmatics/linden-1` accepts only `16000`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveTranscription(
        InputFormat|string $inputFormat,
        TranscriptionEngine|string $transcriptionEngine,
        ?int $endpointing = null,
        ?bool $interimResults = null,
        ?string $keyterm = null,
        ?string $keywords = null,
        ?string $language = null,
        Model|string|null $model = null,
        ?string $redact = null,
        ?int $sampleRate = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
