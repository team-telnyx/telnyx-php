<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartTranscriptionParams;

use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxConfig;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxMultiConfig;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramNova2SpecialtyConfig;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramNova3MedicalConfig;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\TranscriptionEngineCommunityConfig;
use Telnyx\Calls\Actions\DeepgramNova2Config;
use Telnyx\Calls\Actions\DeepgramNova3Config;
use Telnyx\Calls\Actions\TranscriptionEngineAConfig;
use Telnyx\Calls\Actions\TranscriptionEngineAssemblyaiConfig;
use Telnyx\Calls\Actions\TranscriptionEngineAzureConfig;
use Telnyx\Calls\Actions\TranscriptionEngineBConfig;
use Telnyx\Calls\Actions\TranscriptionEngineCohereConfig;
use Telnyx\Calls\Actions\TranscriptionEngineGoogleConfig;
use Telnyx\Calls\Actions\TranscriptionEngineHumainConfig;
use Telnyx\Calls\Actions\TranscriptionEngineParakeetConfig;
use Telnyx\Calls\Actions\TranscriptionEngineReson8Config;
use Telnyx\Calls\Actions\TranscriptionEngineSonioxConfig;
use Telnyx\Calls\Actions\TranscriptionEngineSpeechmaticsConfig;
use Telnyx\Calls\Actions\TranscriptionEngineTelnyxConfig;
use Telnyx\Calls\Actions\TranscriptionEngineXaiConfig;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * Engine-specific settings. For a built-in engine, the object matching `transcription_engine`. For a community engine, its settings: the required `api_key_ref`, and an optional `transcription_model`, `language` and `interim_results`.
 *
 * @phpstan-import-type TranscriptionEngineGoogleConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineGoogleConfig
 * @phpstan-import-type TranscriptionEngineTelnyxConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineTelnyxConfig
 * @phpstan-import-type DeepgramNova2ConfigShape from \Telnyx\Calls\Actions\DeepgramNova2Config
 * @phpstan-import-type DeepgramNova2SpecialtyConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramNova2SpecialtyConfig
 * @phpstan-import-type DeepgramNova3ConfigShape from \Telnyx\Calls\Actions\DeepgramNova3Config
 * @phpstan-import-type DeepgramNova3MedicalConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramNova3MedicalConfig
 * @phpstan-import-type DeepgramFluxConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxConfig
 * @phpstan-import-type DeepgramFluxMultiConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\DeepgramFluxMultiConfig
 * @phpstan-import-type TranscriptionEngineAzureConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineAzureConfig
 * @phpstan-import-type TranscriptionEngineXaiConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineXaiConfig
 * @phpstan-import-type TranscriptionEngineAssemblyaiConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineAssemblyaiConfig
 * @phpstan-import-type TranscriptionEngineSpeechmaticsConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineSpeechmaticsConfig
 * @phpstan-import-type TranscriptionEngineSonioxConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineSonioxConfig
 * @phpstan-import-type TranscriptionEngineParakeetConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineParakeetConfig
 * @phpstan-import-type TranscriptionEngineHumainConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineHumainConfig
 * @phpstan-import-type TranscriptionEngineReson8ConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineReson8Config
 * @phpstan-import-type TranscriptionEngineCohereConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineCohereConfig
 * @phpstan-import-type TranscriptionEngineAConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineAConfig
 * @phpstan-import-type TranscriptionEngineBConfigShape from \Telnyx\Calls\Actions\TranscriptionEngineBConfig
 * @phpstan-import-type TranscriptionEngineCommunityConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\TranscriptionEngineCommunityConfig
 *
 * @phpstan-type TranscriptionEngineConfigVariants = TranscriptionEngineGoogleConfig|TranscriptionEngineTelnyxConfig|DeepgramNova2Config|DeepgramNova2SpecialtyConfig|DeepgramNova3Config|DeepgramNova3MedicalConfig|DeepgramFluxConfig|DeepgramFluxMultiConfig|TranscriptionEngineAzureConfig|TranscriptionEngineXaiConfig|TranscriptionEngineAssemblyaiConfig|TranscriptionEngineSpeechmaticsConfig|TranscriptionEngineSonioxConfig|TranscriptionEngineParakeetConfig|TranscriptionEngineHumainConfig|TranscriptionEngineReson8Config|TranscriptionEngineCohereConfig|TranscriptionEngineAConfig|TranscriptionEngineBConfig|TranscriptionEngineCommunityConfig
 * @phpstan-type TranscriptionEngineConfigShape = TranscriptionEngineConfigVariants|TranscriptionEngineGoogleConfigShape|TranscriptionEngineTelnyxConfigShape|DeepgramNova2ConfigShape|DeepgramNova2SpecialtyConfigShape|DeepgramNova3ConfigShape|DeepgramNova3MedicalConfigShape|DeepgramFluxConfigShape|DeepgramFluxMultiConfigShape|TranscriptionEngineAzureConfigShape|TranscriptionEngineXaiConfigShape|TranscriptionEngineAssemblyaiConfigShape|TranscriptionEngineSpeechmaticsConfigShape|TranscriptionEngineSonioxConfigShape|TranscriptionEngineParakeetConfigShape|TranscriptionEngineHumainConfigShape|TranscriptionEngineReson8ConfigShape|TranscriptionEngineCohereConfigShape|TranscriptionEngineAConfigShape|TranscriptionEngineBConfigShape|TranscriptionEngineCommunityConfigShape
 */
final class TranscriptionEngineConfig implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            TranscriptionEngineGoogleConfig::class,
            TranscriptionEngineTelnyxConfig::class,
            DeepgramNova2Config::class,
            DeepgramNova2SpecialtyConfig::class,
            DeepgramNova3Config::class,
            DeepgramNova3MedicalConfig::class,
            DeepgramFluxConfig::class,
            DeepgramFluxMultiConfig::class,
            TranscriptionEngineAzureConfig::class,
            TranscriptionEngineXaiConfig::class,
            TranscriptionEngineAssemblyaiConfig::class,
            TranscriptionEngineSpeechmaticsConfig::class,
            TranscriptionEngineSonioxConfig::class,
            TranscriptionEngineParakeetConfig::class,
            TranscriptionEngineHumainConfig::class,
            TranscriptionEngineReson8Config::class,
            TranscriptionEngineCohereConfig::class,
            TranscriptionEngineAConfig::class,
            TranscriptionEngineBConfig::class,
            TranscriptionEngineCommunityConfig::class,
        ];
    }
}
