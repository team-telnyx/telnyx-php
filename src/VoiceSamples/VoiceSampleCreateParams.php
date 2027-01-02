<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\FileParam;

/**
 * Stores a reference recording that can seed voice clones for any provider and model. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum file size: 20MB. The audio is converted to 24 kHz mono WAV and trimmed to 60 seconds; each clone derives its own cut from it.
 *
 * @see Telnyx\Services\VoiceSamplesService::create()
 *
 * @phpstan-type VoiceSampleCreateParamsShape = array{
 *   audioFile: string|FileParam,
 *   language: string,
 *   name: string,
 *   refText?: string|null,
 * }
 */
final class VoiceSampleCreateParams implements BaseModel
{
    /** @use SdkModel<VoiceSampleCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Reference audio file. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum size: 20MB. Trimmed to 60 seconds.
     */
    #[Required('audio_file')]
    public string $audioFile;

    /**
     * ISO 639-1 language spoken in the sample (for example `en` or `ar`). Must be supported by at least one voice clone model. A regional code such as `en-US` is stored as its base code (`en`); each voice clone maps it to its model's form.
     */
    #[Required]
    public string $language;

    /**
     * Name of the voice sample. Must not be blank and must be unique per organization.
     */
    #[Required]
    public string $name;

    /**
     * Optional exact transcript of the uploaded audio.
     */
    #[Optional('ref_text')]
    public ?string $refText;

    /**
     * `new VoiceSampleCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VoiceSampleCreateParams::with(audioFile: ..., language: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VoiceSampleCreateParams)
     *   ->withAudioFile(...)
     *   ->withLanguage(...)
     *   ->withName(...)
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
        string|FileParam $audioFile,
        string $language,
        string $name,
        ?string $refText = null,
    ): self {
        $self = new self;

        $self['audioFile'] = $audioFile;
        $self['language'] = $language;
        $self['name'] = $name;

        null !== $refText && $self['refText'] = $refText;

        return $self;
    }

    /**
     * Reference audio file. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum size: 20MB. Trimmed to 60 seconds.
     */
    public function withAudioFile(string|FileParam $audioFile): self
    {
        $self = clone $this;
        $self['audioFile'] = $audioFile;

        return $self;
    }

    /**
     * ISO 639-1 language spoken in the sample (for example `en` or `ar`). Must be supported by at least one voice clone model. A regional code such as `en-US` is stored as its base code (`en`); each voice clone maps it to its model's form.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Name of the voice sample. Must not be blank and must be unique per organization.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Optional exact transcript of the uploaded audio.
     */
    public function withRefText(string $refText): self
    {
        $self = clone $this;
        $self['refText'] = $refText;

        return $self;
    }
}
