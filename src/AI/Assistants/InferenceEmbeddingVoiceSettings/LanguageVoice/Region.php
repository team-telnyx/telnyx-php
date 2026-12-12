<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice;

/**
 * ElevenLabs data residency stack that this entry's `api_key_ref` belongs to: `global` or a two-letter region code (e.g. `eu`). Requires the entry's own `api_key_ref`.
 */
enum Region: string
{
    case GLOBAL = 'global';
}
