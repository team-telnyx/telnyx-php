<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartRecordingParams;

/**
 * Engine to use for speech recognition. `A` - `Google`, `B` - `Telnyx`, `deepgram/nova-3` - `Deepgram Nova-3`, `nvidia/parakeet-v3` - `NVIDIA Parakeet`. Note: `deepgram/nova-3` supports only `en` and `en-{Region}` languages. When `redaction` is set, leave this out or set a Deepgram engine.
 */
enum TranscriptionEngine: string
{
    case A = 'A';

    case B = 'B';

    case DEEPGRAM_LOWERCASE = 'deepgram';

    case DEEPGRAM_CAPITALIZED = 'Deepgram';

    case DEEPGRAM_NOVA_2 = 'deepgram/nova-2';

    case DEEPGRAM_NOVA_3 = 'deepgram/nova-3';

    case SPEECHMATICS_STANDARD = 'speechmatics/standard';

    case NVIDIA_PARAKEET_V3 = 'nvidia/parakeet-v3';
}
