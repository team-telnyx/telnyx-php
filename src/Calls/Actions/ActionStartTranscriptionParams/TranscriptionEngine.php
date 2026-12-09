<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartTranscriptionParams;

/**
 * Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. Any other name is the unique name of a community-registered STT engine, called with the key in `transcription_engine_config.api_key_ref` — see [Community STT engines](/docs/voice/stt/community-engines).
 */
enum TranscriptionEngine: string
{
    case GOOGLE = 'Google';

    case TELNYX = 'Telnyx';

    case DEEPGRAM = 'Deepgram';

    case AZURE = 'Azure';

    case X_AI = 'xAI';

    case ASSEMBLY_AI = 'AssemblyAI';

    case SPEECHMATICS = 'Speechmatics';

    case SONIOX = 'Soniox';

    case PARAKEET = 'Parakeet';

    case HUMAIN = 'Humain';

    case RESON8 = 'Reson8';

    case COHERE = 'Cohere';

    case FISH_AUDIO = 'FishAudio';

    case A = 'A';

    case B = 'B';
}
