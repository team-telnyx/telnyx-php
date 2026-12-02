<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings;

use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\MediaURL;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * Optional sound played to the caller while the assistant runs a tool (for example a webhook or MCP tool). It replaces the background audio until the tool responds, then the background audio resumes. Defaults to null, which plays no sound; send `null` on update to clear it. Not played in conference calls.
 *
 * @phpstan-import-type PredefinedMediaShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\PredefinedMedia
 * @phpstan-import-type MediaURLShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\ToolCallAudio\MediaURL
 *
 * @phpstan-type ToolCallAudioVariants = PredefinedMedia|MediaURL
 * @phpstan-type ToolCallAudioShape = ToolCallAudioVariants|PredefinedMediaShape|MediaURLShape
 */
final class ToolCallAudio implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [PredefinedMedia::class, MediaURL::class];
    }
}
