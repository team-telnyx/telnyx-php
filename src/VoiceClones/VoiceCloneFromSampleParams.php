<?php

declare(strict_types=1);

namespace Telnyx\VoiceClones;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\Gender;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\ModelID;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\Provider;

/**
 * Clones a stored voice sample with any provider and model. The sample is cut per model: 10 seconds, cut at a pause for Qwen3TTS, Bayan, and Resemble; up to 60 seconds for Ultra; as is for Minimax. For models that use a transcript (Qwen3TTS, Bayan), `ref_text` is transcribed from that exact cut unless given. Automatic transcription is available only in US data locality; elsewhere, Bayan clones require `ref_text`. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. Ultra clones return `202` with status `pending`; all other models return `201` with status `active`.
 *
 * @see Telnyx\Services\VoiceClonesService::fromSample()
 *
 * @phpstan-type VoiceCloneFromSampleParamsShape = array{
 *   name: string,
 *   voiceSampleID: string,
 *   gender?: null|Gender|value-of<Gender>,
 *   label?: string|null,
 *   language?: string|null,
 *   modelID?: null|ModelID|value-of<ModelID>,
 *   provider?: null|Provider|value-of<Provider>,
 *   refText?: string|null,
 * }
 */
final class VoiceCloneFromSampleParams implements BaseModel
{
    /** @use SdkModel<VoiceCloneFromSampleParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Name for the voice clone. Must not be blank and must be unique per organization and provider.
     */
    #[Required]
    public string $name;

    /**
     * UUID of the voice sample to clone from.
     */
    #[Required('voice_sample_id')]
    public string $voiceSampleID;

    /**
     * Gender of the voice clone.
     *
     * @var value-of<Gender>|null $gender
     */
    #[Optional(enum: Gender::class)]
    public ?string $gender;

    /**
     * Optional custom label describing the voice style.
     */
    #[Optional]
    public ?string $label;

    /**
     * Clone language. Defaults to the voice sample's language, mapped to the model's language code (for example `en` becomes `en-US` for Resemble `Pro`). A language the model doesn't support returns `422`.
     */
    #[Optional]
    public ?string $language;

    /**
     * Model to clone with. Valid `provider` and `model_id` pairs: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. Defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`; required for `resemble`.
     *
     * @var value-of<ModelID>|null $modelID
     */
    #[Optional('model_id', enum: ModelID::class)]
    public ?string $modelID;

    /**
     * Voice clone provider. Defaults to `telnyx`.
     *
     * @var value-of<Provider>|null $provider
     */
    #[Optional(enum: Provider::class)]
    public ?string $provider;

    /**
     * Exact transcript of this model's cut, overriding the automatic one. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. When omitted, the sample's own `ref_text` is used if the cut keeps the whole sample; otherwise the cut is transcribed automatically, in US data locality only. Bayan needs a transcript, so outside US data locality pass `ref_text` unless the sample's own `ref_text` applies.
     */
    #[Optional('ref_text')]
    public ?string $refText;

    /**
     * `new VoiceCloneFromSampleParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VoiceCloneFromSampleParams::with(name: ..., voiceSampleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VoiceCloneFromSampleParams)->withName(...)->withVoiceSampleID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Gender|value-of<Gender>|null $gender
     * @param ModelID|value-of<ModelID>|null $modelID
     * @param Provider|value-of<Provider>|null $provider
     */
    public static function with(
        string $name,
        string $voiceSampleID,
        Gender|string|null $gender = null,
        ?string $label = null,
        ?string $language = null,
        ModelID|string|null $modelID = null,
        Provider|string|null $provider = null,
        ?string $refText = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['voiceSampleID'] = $voiceSampleID;

        null !== $gender && $self['gender'] = $gender;
        null !== $label && $self['label'] = $label;
        null !== $language && $self['language'] = $language;
        null !== $modelID && $self['modelID'] = $modelID;
        null !== $provider && $self['provider'] = $provider;
        null !== $refText && $self['refText'] = $refText;

        return $self;
    }

    /**
     * Name for the voice clone. Must not be blank and must be unique per organization and provider.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * UUID of the voice sample to clone from.
     */
    public function withVoiceSampleID(string $voiceSampleID): self
    {
        $self = clone $this;
        $self['voiceSampleID'] = $voiceSampleID;

        return $self;
    }

    /**
     * Gender of the voice clone.
     *
     * @param Gender|value-of<Gender> $gender
     */
    public function withGender(Gender|string $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }

    /**
     * Optional custom label describing the voice style.
     */
    public function withLabel(string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * Clone language. Defaults to the voice sample's language, mapped to the model's language code (for example `en` becomes `en-US` for Resemble `Pro`). A language the model doesn't support returns `422`.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Model to clone with. Valid `provider` and `model_id` pairs: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. Defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`; required for `resemble`.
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
     * Voice clone provider. Defaults to `telnyx`.
     *
     * @param Provider|value-of<Provider> $provider
     */
    public function withProvider(Provider|string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }

    /**
     * Exact transcript of this model's cut, overriding the automatic one. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. When omitted, the sample's own `ref_text` is used if the cut keeps the whole sample; otherwise the cut is transcribed automatically, in US data locality only. Bayan needs a transcript, so outside US data locality pass `ref_text` unless the sample's own `ref_text` applies.
     */
    public function withRefText(string $refText): self
    {
        $self = clone $this;
        $self['refText'] = $refText;

        return $self;
    }
}
