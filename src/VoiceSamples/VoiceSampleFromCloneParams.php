<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Turns an existing uploaded voice clone's stored audio into a reusable voice sample and links the clone to it. The audio is the clone's processed copy (often 10 seconds), so the sample has `source: clone`.
 *
 * @see Telnyx\Services\VoiceSamplesService::fromClone()
 *
 * @phpstan-type VoiceSampleFromCloneParamsShape = array{
 *   voiceCloneID: string,
 *   language?: string|null,
 *   name?: string|null,
 *   refText?: string|null,
 * }
 */
final class VoiceSampleFromCloneParams implements BaseModel
{
    /** @use SdkModel<VoiceSampleFromCloneParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * UUID of an uploaded voice clone of this organization.
     */
    #[Required('voice_clone_id')]
    public string $voiceCloneID;

    /**
     * ISO 639-1 language of the audio. Defaults to the clone's language; required when the clone's language is `auto` or unset.
     */
    #[Optional]
    public ?string $language;

    /**
     * Name of the voice sample. Must be unique per organization. Defaults to the clone's name.
     */
    #[Optional]
    public ?string $name;

    /**
     * Optional exact transcript of the clone's stored audio.
     */
    #[Optional('ref_text')]
    public ?string $refText;

    /**
     * `new VoiceSampleFromCloneParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VoiceSampleFromCloneParams::with(voiceCloneID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VoiceSampleFromCloneParams)->withVoiceCloneID(...)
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
     */
    public static function with(
        string $voiceCloneID,
        ?string $language = null,
        ?string $name = null,
        ?string $refText = null,
    ): self {
        $self = new self;

        $self['voiceCloneID'] = $voiceCloneID;

        null !== $language && $self['language'] = $language;
        null !== $name && $self['name'] = $name;
        null !== $refText && $self['refText'] = $refText;

        return $self;
    }

    /**
     * UUID of an uploaded voice clone of this organization.
     */
    public function withVoiceCloneID(string $voiceCloneID): self
    {
        $self = clone $this;
        $self['voiceCloneID'] = $voiceCloneID;

        return $self;
    }

    /**
     * ISO 639-1 language of the audio. Defaults to the clone's language; required when the clone's language is `auto` or unset.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Name of the voice sample. Must be unique per organization. Defaults to the clone's name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Optional exact transcript of the clone's stored audio.
     */
    public function withRefText(string $refText): self
    {
        $self = clone $this;
        $self['refText'] = $refText;

        return $self;
    }
}
