<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\TranscriptionFallbackModel;

/**
 * The fallback model. It must be a streaming model other than `transcription.model` and the other fallbacks: `deepgram/flux`, `deepgram/nova-3`, `deepgram/nova-2`, `assemblyai/stt-3-7-realtime-agent` (or its legacy aliases `assemblyai/universal-3-6-pro`, `assemblyai/universal-3-5-pro`, and `assemblyai/universal-streaming`), `xai/grok-stt`, `soniox/stt-rt-v4`, `soniox/stt-rt-v5`, `soniox/stt-rt-v6`, `humain/realtime`, `reson8/turns`, or `fish/transcribe-stream-2`.
 */
enum Model: string
{
    case DEEPGRAM_FLUX = 'deepgram/flux';

    case DEEPGRAM_NOVA_3 = 'deepgram/nova-3';

    case DEEPGRAM_NOVA_2 = 'deepgram/nova-2';

    case ASSEMBLYAI_STT_3_7_REALTIME_AGENT = 'assemblyai/stt-3-7-realtime-agent';

    case ASSEMBLYAI_UNIVERSAL_3_6_PRO = 'assemblyai/universal-3-6-pro';

    case ASSEMBLYAI_UNIVERSAL_3_5_PRO = 'assemblyai/universal-3-5-pro';

    case ASSEMBLYAI_UNIVERSAL_STREAMING = 'assemblyai/universal-streaming';

    case XAI_GROK_STT = 'xai/grok-stt';

    case SONIOX_STT_RT_V4 = 'soniox/stt-rt-v4';

    case SONIOX_STT_RT_V5 = 'soniox/stt-rt-v5';

    case SONIOX_STT_RT_V6 = 'soniox/stt-rt-v6';

    case HUMAIN_REALTIME = 'humain/realtime';

    case RESON8_TURNS = 'reson8/turns';

    case FISH_TRANSCRIBE_STREAM_2 = 'fish/transcribe-stream-2';
}
