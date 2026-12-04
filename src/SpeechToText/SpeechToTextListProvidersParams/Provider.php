<?php

declare(strict_types=1);

namespace Telnyx\SpeechToText\SpeechToTextListProvidersParams;

/**
 * Filter to entries for a specific STT provider: a built-in provider, or the name of a community STT engine your organization can use. The built-in values mirror the providers advertised across the speech-to-text spec (including `google` and `telnyx`, which are accepted as WebSocket transcription engines). A provider that has no models currently registered for any service type, or a name that matches no engine you can use, returns an empty `data` array rather than an error.
 */
enum Provider: string
{
    case DEEPGRAM = 'deepgram';

    case SPEECHMATICS = 'speechmatics';

    case ASSEMBLYAI = 'assemblyai';

    case XAI = 'xai';

    case SONIOX = 'soniox';

    case PARAKEET = 'parakeet';

    case HUMAIN = 'humain';

    case RESON8 = 'reson8';

    case FISH = 'fish';

    case COHERE = 'cohere';

    case AZURE = 'azure';

    case OPENAI = 'openai';

    case GOOGLE = 'google';

    case TELNYX = 'telnyx';
}
