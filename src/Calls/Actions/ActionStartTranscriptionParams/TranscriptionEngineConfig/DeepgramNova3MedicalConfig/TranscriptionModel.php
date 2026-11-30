<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramNova3MedicalConfig;

enum TranscriptionModel: string
{
    case DEEPGRAM_NOVA_3_MEDICAL = 'deepgram/nova-3-medical';
}
