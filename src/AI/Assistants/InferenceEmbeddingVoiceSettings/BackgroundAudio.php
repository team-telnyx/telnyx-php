<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings;

use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaName;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaURL;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\PredefinedMedia;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * Optional background audio to play on the call. Use a predefined media bed, or supply a looped MP3 URL. If a media URL is chosen in the portal, customers can preview it before saving.
 *
 * @phpstan-import-type PredefinedMediaShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\PredefinedMedia
 * @phpstan-import-type MediaURLShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaURL
 * @phpstan-import-type MediaNameShape from \Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\MediaName
 *
 * @phpstan-type BackgroundAudioVariants = PredefinedMedia|MediaURL|MediaName
 * @phpstan-type BackgroundAudioShape = BackgroundAudioVariants|PredefinedMediaShape|MediaURLShape|MediaNameShape
 */
final class BackgroundAudio implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [PredefinedMedia::class, MediaURL::class, MediaName::class];
    }
}
