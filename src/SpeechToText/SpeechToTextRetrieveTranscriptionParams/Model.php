<?php

declare(strict_types=1);

namespace Telnyx\SpeechToText\SpeechToTextRetrieveTranscriptionParams;

/**
 * The specific model to use within the selected transcription engine.
 */
enum Model: string
{
    case FAST = 'fast';

    case DEEPGRAM_NOVA_2 = 'deepgram/nova-2';

    case DEEPGRAM_NOVA_3 = 'deepgram/nova-3';

    case LATEST_LONG = 'latest_long';

    case LATEST_SHORT = 'latest_short';

    case COMMAND_AND_SEARCH = 'command_and_search';

    case PHONE_CALL = 'phone_call';

    case VIDEO = 'video';

    case DEFAULT = 'default';

    case MEDICAL_CONVERSATION = 'medical_conversation';

    case MEDICAL_DICTATION = 'medical_dictation';

    case OPENAI_WHISPER_TINY = 'openai/whisper-tiny';

    case OPENAI_WHISPER_LARGE_V3_TURBO = 'openai/whisper-large-v3-turbo';

    case XAI_GROK_STT = 'xai/grok-stt';

    case SPEECHMATICS_STANDARD = 'speechmatics/standard';

    case SPEECHMATICS_LINDEN_1 = 'speechmatics/linden-1';

    case SONIOX_STT_RT_V4 = 'soniox/stt-rt-v4';

    case SONIOX_STT_RT_V6 = 'soniox/stt-rt-v6';

    case NVIDIA_PARAKEET_V3 = 'nvidia/parakeet-v3';

    case OMI_HEALTH_OMI_MED_STT_V1 = 'omi-health/omi-med-stt-v1';

    case HUMAIN_REALTIME = 'humain/realtime';

    case RESON8_TURNS = 'reson8/turns';

    case FISH_TRANSCRIBE_STREAM_2 = 'fish/transcribe-stream-2';

    case COHERE_AR_STT = 'cohere/ar-stt';
}
