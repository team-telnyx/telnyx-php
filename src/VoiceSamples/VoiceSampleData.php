<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\VoiceSamples\VoiceSampleData\RecordType;
use Telnyx\VoiceSamples\VoiceSampleData\Source;

/**
 * A reusable reference recording for voice cloning.
 *
 * @phpstan-type VoiceSampleDataShape = array{
 *   id?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   durationS?: float|null,
 *   language?: string|null,
 *   name?: string|null,
 *   recordType?: null|RecordType|value-of<RecordType>,
 *   refText?: string|null,
 *   size?: int|null,
 *   source?: null|Source|value-of<Source>,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class VoiceSampleData implements BaseModel
{
    /** @use SdkModel<VoiceSampleDataShape> */
    use SdkModel;

    /**
     * Unique identifier for the voice sample.
     */
    #[Optional]
    public ?string $id;

    /**
     * Timestamp when the voice sample was created.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * Duration of the stored audio in seconds (at most 60).
     */
    #[Optional('duration_s')]
    public ?float $durationS;

    /**
     * ISO 639-1 language code of the voice sample.
     */
    #[Optional]
    public ?string $language;

    /**
     * Name of the voice sample.
     */
    #[Optional]
    public ?string $name;

    /**
     * Identifies the resource type.
     *
     * @var value-of<RecordType>|null $recordType
     */
    #[Optional('record_type', enum: RecordType::class)]
    public ?string $recordType;

    /**
     * User-supplied transcript of the full sample, if any.
     */
    #[Optional('ref_text', nullable: true)]
    public ?string $refText;

    /**
     * Stored audio size in bytes.
     */
    #[Optional]
    public ?int $size;

    /**
     * How the sample was created: `upload` for an uploaded recording, or `clone` when rebuilt from a voice clone's stored copy (often only 10 seconds).
     *
     * @var value-of<Source>|null $source
     */
    #[Optional(enum: Source::class)]
    public ?string $source;

    /**
     * Timestamp when the voice sample was last updated.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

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
     * @param Source|value-of<Source>|null $source
     */
    public static function with(
        string|Omitted|null $refText = Omitted::VALUE,
        ?string $id = null,
        ?\DateTimeInterface $createdAt = null,
        ?float $durationS = null,
        ?string $language = null,
        ?string $name = null,
        RecordType|string|null $recordType = null,
        ?int $size = null,
        Source|string|null $source = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $durationS && $self['durationS'] = $durationS;
        null !== $language && $self['language'] = $language;
        null !== $name && $self['name'] = $name;
        null !== $recordType && $self['recordType'] = $recordType;
        Omitted::VALUE !== $refText && $self['refText'] = $refText;
        null !== $size && $self['size'] = $size;
        null !== $source && $self['source'] = $source;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Unique identifier for the voice sample.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Timestamp when the voice sample was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Duration of the stored audio in seconds (at most 60).
     */
    public function withDurationS(float $durationS): self
    {
        $self = clone $this;
        $self['durationS'] = $durationS;

        return $self;
    }

    /**
     * ISO 639-1 language code of the voice sample.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Name of the voice sample.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
     * User-supplied transcript of the full sample, if any.
     */
    public function withRefText(?string $refText): self
    {
        $self = clone $this;
        $self['refText'] = $refText;

        return $self;
    }

    /**
     * Stored audio size in bytes.
     */
    public function withSize(int $size): self
    {
        $self = clone $this;
        $self['size'] = $size;

        return $self;
    }

    /**
     * How the sample was created: `upload` for an uploaded recording, or `clone` when rebuilt from a voice clone's stored copy (often only 10 seconds).
     *
     * @param Source|value-of<Source> $source
     */
    public function withSource(Source|string $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * Timestamp when the voice sample was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
