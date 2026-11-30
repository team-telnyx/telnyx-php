<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionStartRequest\TranscriptionEngineConfig\DeepgramFluxMultiConfig;

enum TranscriptionModel: string
{
    case DEEPGRAM_FLUX_MULTI = 'deepgram/flux-multi';
}
