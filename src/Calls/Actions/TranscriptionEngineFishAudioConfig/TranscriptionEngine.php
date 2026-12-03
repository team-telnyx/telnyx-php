<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionEngineFishAudioConfig;

/**
 * Engine identifier for Fish Audio transcription service.
 */
enum TranscriptionEngine: string
{
    case FISH_AUDIO = 'FishAudio';
}
