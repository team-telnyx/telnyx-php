<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams;

/**
 * Target voice clone model. Must match `provider`: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. On `/reference`, defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`. On `/audio`, omit it to download the full stored recording.
 */
enum ModelID: string
{
    case QWEN3_TTS = 'Qwen3TTS';

    case ULTRA = 'Ultra';

    case BAYAN = 'Bayan';

    case SPEECH_2_8_TURBO = 'speech-2.8-turbo';

    case PRO = 'Pro';

    case TURBO = 'Turbo';

    case URDU = 'Urdu';
}
