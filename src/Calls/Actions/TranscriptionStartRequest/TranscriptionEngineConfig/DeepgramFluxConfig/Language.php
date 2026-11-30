<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionStartRequest\TranscriptionEngineConfig\DeepgramFluxConfig;

/**
 * Language to transcribe. `deepgram/flux` supports English only.
 */
enum Language: string
{
    case EN = 'en';
}
