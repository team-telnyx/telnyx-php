<?php

declare(strict_types=1);

namespace Telnyx\Calls\ConversationRelayLanguage;

/**
 * Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. When provided in a Conversation Relay language entry, Telnyx derives `transcription_provider` and `speech_model` for that language. Any other name is the unique name of a community-registered STT engine: its key goes in `transcription_engine_config.api_key_ref` and its model, if any, in `transcription_engine_config.transcription_model` — see [Community STT engines](/docs/voice/stt/community-engines).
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

    case A = 'A';

    case B = 'B';
}
