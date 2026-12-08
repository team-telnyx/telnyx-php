<?php

declare(strict_types=1);

namespace Telnyx\SpeechToText\SpeechToTextRetrieveTranscriptionParams;

/**
 * The format of input audio stream. Supported formats vary by engine and model; `mulaw` and `alaw` are raw telephony encodings and need `sample_rate`. See [Audio formats](https://developers.telnyx.com/docs/voice/stt/websocket-streaming/parameters/audio-formats).
 */
enum InputFormat: string
{
    case MP3 = 'mp3';

    case WAV = 'wav';

    case LINEAR16 = 'linear16';

    case LINEAR32 = 'linear32';

    case MULAW = 'mulaw';

    case ALAW = 'alaw';
}
