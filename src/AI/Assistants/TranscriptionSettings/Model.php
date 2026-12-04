<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\TranscriptionSettings;

/**
 * The speech to text model to be used by the voice assistant. All Deepgram models are run on-premise.
 *
 * - `deepgram/flux` is optimized for turn-taking with multilingual language hints.
 * - `deepgram/nova-3` is multilingual with automatic language detection.
 * - `deepgram/nova-2` is Deepgram's previous-generation multilingual model.
 * - `speechmatics/standard` is a Speechmatics model self-hosted by Telnyx; it supports a fixed set of language packs (including bilingual packs such as `ar_en`) and defaults to `en`.
 * - `speechmatics/linden-1` (preview) is a vendor-hosted streaming model with no auto-detect; set `language` from Speechmatics' Realtime language list (defaults to `en`).
 * - `azure/fast` is a multilingual Azure transcription model.
 * - `assemblyai/stt-3-7-realtime-agent` (AssemblyAI STT-3.7 Realtime Agent) is a multilingual streaming model with configurable turn detection. The legacy aliases `assemblyai/universal-3-6-pro`, `assemblyai/universal-3-5-pro`, and `assemblyai/universal-streaming` are still accepted and run the same model.
 * - `xai/grok-stt` is a multilingual Grok STT model.
 * - `soniox/stt-rt-v4`, `soniox/stt-rt-v5`, and `soniox/stt-rt-v6` are multilingual streaming models with automatic language detection, configurable endpointing, term biasing (`context`), and `language_hints`.
 * - `nvidia/parakeet-v3` is a multilingual transcription model with automatic language detection.
 * - `omi-health/omi-med-stt-v1` is an English-only medical transcription model (Parakeet-based).
 * - `humain/realtime` is a streaming model with native Arabic and Arabic/English code-switching support.
 * - `reson8/turns` is a turn-based streaming model covering 10 European languages with automatic language detection.
 * - `fish/transcribe-stream-2` is a vendor-hosted turn-based streaming model that detects the language of each turn across 29 languages.
 * - `cohere/ar-stt` is a non-streaming Arabic and English transcription model.
 * - `telnyx/basira` is a non-streaming Arabic transcription model.
 * - Any other `model` is the name of a community STT engine published by another organization or registered by you (its default model is used), or `<engine>/<model>` for one of that engine's own models, called with your own key (`api_key_ref`, required). See [Community STT engines](/docs/voice/stt/community-engines) and the [Community STT Engines API](/api-reference/community-stt-engines/register-a-community-stt-engine).
 */
enum Model: string
{
    case DEEPGRAM_FLUX = 'deepgram/flux';

    case DEEPGRAM_NOVA_3 = 'deepgram/nova-3';

    case DEEPGRAM_NOVA_2 = 'deepgram/nova-2';

    case SPEECHMATICS_STANDARD = 'speechmatics/standard';

    case SPEECHMATICS_LINDEN_1 = 'speechmatics/linden-1';

    case AZURE_FAST = 'azure/fast';

    case ASSEMBLYAI_STT_3_7_REALTIME_AGENT = 'assemblyai/stt-3-7-realtime-agent';

    case ASSEMBLYAI_UNIVERSAL_3_6_PRO = 'assemblyai/universal-3-6-pro';

    case ASSEMBLYAI_UNIVERSAL_3_5_PRO = 'assemblyai/universal-3-5-pro';

    case ASSEMBLYAI_UNIVERSAL_STREAMING = 'assemblyai/universal-streaming';

    case XAI_GROK_STT = 'xai/grok-stt';

    case SONIOX_STT_RT_V4 = 'soniox/stt-rt-v4';

    case SONIOX_STT_RT_V5 = 'soniox/stt-rt-v5';

    case SONIOX_STT_RT_V6 = 'soniox/stt-rt-v6';

    case NVIDIA_PARAKEET_V3 = 'nvidia/parakeet-v3';

    case OMI_HEALTH_OMI_MED_STT_V1 = 'omi-health/omi-med-stt-v1';

    case HUMAIN_REALTIME = 'humain/realtime';

    case RESON8_TURNS = 'reson8/turns';

    case FISH_TRANSCRIBE_STREAM_2 = 'fish/transcribe-stream-2';

    case COHERE_AR_STT = 'cohere/ar-stt';

    case TELNYX_BASIRA = 'telnyx/basira';

    case DISTIL_WHISPER_DISTIL_LARGE_V2 = 'distil-whisper/distil-large-v2';

    case OPENAI_WHISPER_LARGE_V3_TURBO = 'openai/whisper-large-v3-turbo';
}
