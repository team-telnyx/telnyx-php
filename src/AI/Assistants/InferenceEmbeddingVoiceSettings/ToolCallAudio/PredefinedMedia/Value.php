<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia;

/**
 * The predefined media to use. `typing` plays a keyboard typing sound.
 */
enum Value: string
{
    case TYPING = 'typing';
}
