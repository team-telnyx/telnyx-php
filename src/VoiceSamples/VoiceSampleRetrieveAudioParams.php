<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\ModelID;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\Provider;

/**
 * Downloads the stored master recording (24 kHz mono WAV, at most 60 seconds). With `model_id`, returns the exact cut a voice clone with that model would use instead.
 *
 * @see Telnyx\Services\VoiceSamplesService::retrieveAudio()
 *
 * @phpstan-type VoiceSampleRetrieveAudioParamsShape = array{
 *   language?: string|null,
 *   modelID?: null|ModelID|value-of<ModelID>,
 *   provider?: null|Provider|value-of<Provider>,
 * }
 */
final class VoiceSampleRetrieveAudioParams implements BaseModel
{
    /** @use SdkModel<VoiceSampleRetrieveAudioParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Clone language to check against the target model, as on `POST /voice_clones/from_sample`. Defaults to the voice sample's language, mapped to the model's language code. A language the model doesn't support returns `422` with `source.pointer` `/language`. On `/audio`, ignored without `model_id`.
     */
    #[Optional]
    public ?string $language;

    /**
     * Target voice clone model. Must match `provider`: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. On `/reference`, defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`. On `/audio`, omit it to download the full stored recording.
     *
     * @var value-of<ModelID>|null $modelID
     */
    #[Optional(enum: ModelID::class)]
    public ?string $modelID;

    /**
     * Provider of the target model. Defaults to `telnyx`.
     *
     * @var value-of<Provider>|null $provider
     */
    #[Optional(enum: Provider::class)]
    public ?string $provider;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ModelID|value-of<ModelID>|null $modelID
     * @param Provider|value-of<Provider>|null $provider
     */
    public static function with(
        ?string $language = null,
        ModelID|string|null $modelID = null,
        Provider|string|null $provider = null,
    ): self {
        $self = new self;

        null !== $language && $self['language'] = $language;
        null !== $modelID && $self['modelID'] = $modelID;
        null !== $provider && $self['provider'] = $provider;

        return $self;
    }

    /**
     * Clone language to check against the target model, as on `POST /voice_clones/from_sample`. Defaults to the voice sample's language, mapped to the model's language code. A language the model doesn't support returns `422` with `source.pointer` `/language`. On `/audio`, ignored without `model_id`.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Target voice clone model. Must match `provider`: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. On `/reference`, defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`. On `/audio`, omit it to download the full stored recording.
     *
     * @param ModelID|value-of<ModelID> $modelID
     */
    public function withModelID(ModelID|string $modelID): self
    {
        $self = clone $this;
        $self['modelID'] = $modelID;

        return $self;
    }

    /**
     * Provider of the target model. Defaults to `telnyx`.
     *
     * @param Provider|value-of<Provider> $provider
     */
    public function withProvider(Provider|string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }
}
