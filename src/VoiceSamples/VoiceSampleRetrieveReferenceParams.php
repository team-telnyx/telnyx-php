<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\ModelID;
use Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\Provider;

/**
 * Returns the cut a voice clone with this model would use (listen to it with `GET /voice_samples/{id}/audio`, passing the `provider` and `model_id` returned here and the same `language`; without `model_id`, `/audio` returns the full recording instead) and, for models that use a transcript (Qwen3TTS, Bayan), the transcript of that cut. Listen, fix the text if needed, and pass it as `ref_text` to `POST /voice_clones/from_sample`.
 *
 * @see Telnyx\Services\VoiceSamplesService::retrieveReference()
 *
 * @phpstan-type VoiceSampleRetrieveReferenceParamsShape = array{
 *   language?: string|null,
 *   modelID?: null|ModelID|value-of<ModelID>,
 *   provider?: null|Provider|value-of<Provider>,
 * }
 */
final class VoiceSampleRetrieveReferenceParams implements BaseModel
{
    /** @use SdkModel<VoiceSampleRetrieveReferenceParamsShape> */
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
