<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\DeepgramFluxMultiConfig;

enum TranscriptionEngine: string
{
    case DEEPGRAM = 'Deepgram';
}
