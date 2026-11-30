<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionStartRequest\TranscriptionEngineConfig\DeepgramFluxConfig;

enum TranscriptionModel: string
{
    case DEEPGRAM_FLUX = 'deepgram/flux';
}
