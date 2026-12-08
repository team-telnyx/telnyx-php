<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\TranscriptionEngineFishAudioConfig;

/**
 * The model to use for transcription. `fish/transcribe-stream-2` is a vendor-hosted streaming model that delivers transcripts per turn of speech.
 */
enum TranscriptionModel: string
{
    case FISH_TRANSCRIBE_STREAM_2 = 'fish/transcribe-stream-2';
}
