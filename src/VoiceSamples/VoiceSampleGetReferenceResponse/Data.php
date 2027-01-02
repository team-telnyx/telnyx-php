<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse\Data\RecordType;

/**
 * The exact reference audio and transcript a voice clone with this model would use.
 *
 * @phpstan-type DataShape = array{
 *   durationS?: float|null,
 *   modelID?: string|null,
 *   provider?: string|null,
 *   recordType?: null|RecordType|value-of<RecordType>,
 *   refText?: string|null,
 *   voiceSampleID?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Duration of the cut in seconds.
     */
    #[Optional('duration_s')]
    public ?float $durationS;

    /**
     * Target model.
     */
    #[Optional('model_id')]
    public ?string $modelID;

    /**
     * Provider of the target model.
     */
    #[Optional]
    public ?string $provider;

    /**
     * Identifies the resource type.
     *
     * @var value-of<RecordType>|null $recordType
     */
    #[Optional('record_type', enum: RecordType::class)]
    public ?string $recordType;

    /**
     * Transcript the clone would use: the sample's own `ref_text` when the cut keeps the whole sample, otherwise an automatic transcript of the cut. Empty for models that do not use a transcript, or when automatic transcription is needed but unavailable in this region.
     */
    #[Optional('ref_text')]
    public ?string $refText;

    /**
     * UUID of the voice sample.
     */
    #[Optional('voice_sample_id')]
    public ?string $voiceSampleID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param RecordType|value-of<RecordType>|null $recordType
     */
    public static function with(
        ?float $durationS = null,
        ?string $modelID = null,
        ?string $provider = null,
        RecordType|string|null $recordType = null,
        ?string $refText = null,
        ?string $voiceSampleID = null,
    ): self {
        $self = new self;

        null !== $durationS && $self['durationS'] = $durationS;
        null !== $modelID && $self['modelID'] = $modelID;
        null !== $provider && $self['provider'] = $provider;
        null !== $recordType && $self['recordType'] = $recordType;
        null !== $refText && $self['refText'] = $refText;
        null !== $voiceSampleID && $self['voiceSampleID'] = $voiceSampleID;

        return $self;
    }

    /**
     * Duration of the cut in seconds.
     */
    public function withDurationS(float $durationS): self
    {
        $self = clone $this;
        $self['durationS'] = $durationS;

        return $self;
    }

    /**
     * Target model.
     */
    public function withModelID(string $modelID): self
    {
        $self = clone $this;
        $self['modelID'] = $modelID;

        return $self;
    }

    /**
     * Provider of the target model.
     */
    public function withProvider(string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }

    /**
     * Identifies the resource type.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * Transcript the clone would use: the sample's own `ref_text` when the cut keeps the whole sample, otherwise an automatic transcript of the cut. Empty for models that do not use a transcript, or when automatic transcription is needed but unavailable in this region.
     */
    public function withRefText(string $refText): self
    {
        $self = clone $this;
        $self['refText'] = $refText;

        return $self;
    }

    /**
     * UUID of the voice sample.
     */
    public function withVoiceSampleID(string $voiceSampleID): self
    {
        $self = clone $this;
        $self['voiceSampleID'] = $voiceSampleID;

        return $self;
    }
}
