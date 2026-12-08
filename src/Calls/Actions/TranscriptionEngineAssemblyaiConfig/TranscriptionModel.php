<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionEngineAssemblyaiConfig;

/**
 * The model to use for transcription. `assemblyai/stt-3-7-realtime-agent` is the AssemblyAI STT-3.7 Realtime Agent model. `assemblyai/universal-3-6-pro`, `assemblyai/universal-3-5-pro` (the default), and `assemblyai/universal-streaming` are legacy aliases that run the same STT-3.7 Realtime Agent model.
 */
enum TranscriptionModel: string
{
    case ASSEMBLYAI_STT_3_7_REALTIME_AGENT = 'assemblyai/stt-3-7-realtime-agent';

    case ASSEMBLYAI_UNIVERSAL_3_6_PRO = 'assemblyai/universal-3-6-pro';

    case ASSEMBLYAI_UNIVERSAL_3_5_PRO = 'assemblyai/universal-3-5-pro';

    case ASSEMBLYAI_UNIVERSAL_STREAMING = 'assemblyai/universal-streaming';
}
