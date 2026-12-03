<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\DeepgramFluxConfig;

enum TranscriptionEngine: string
{
    case DEEPGRAM = 'Deepgram';
}
