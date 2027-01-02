<?php

declare(strict_types=1);

namespace Telnyx\VoiceClones;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\VoiceClones\VoiceCloneData\Gender;
use Telnyx\VoiceClones\VoiceCloneData\ModelID;
use Telnyx\VoiceClones\VoiceCloneData\Provider;
use Telnyx\VoiceClones\VoiceCloneData\RecordType;
use Telnyx\VoiceClones\VoiceCloneData\Status;

/**
 * A voice clone object.
 *
 * @phpstan-type VoiceCloneDataShape = array{
 *   id?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   gender?: null|Gender|value-of<Gender>,
 *   label?: string|null,
 *   language?: string|null,
 *   modelID?: null|ModelID|value-of<ModelID>,
 *   name?: string|null,
 *   provider?: null|Provider|value-of<Provider>,
 *   providerSupportedModels?: list<string>|null,
 *   providerVoiceID?: string|null,
 *   recordType?: null|RecordType|value-of<RecordType>,
 *   sourceVoiceDesignID?: string|null,
 *   sourceVoiceDesignVersion?: int|null,
 *   status?: null|Status|value-of<Status>,
 *   updatedAt?: \DateTimeInterface|null,
 *   voiceSampleID?: string|null,
 * }
 */
final class VoiceCloneData implements BaseModel
{
    /** @use SdkModel<VoiceCloneDataShape> */
    use SdkModel;

    /**
     * Unique identifier for the voice clone.
     */
    #[Optional]
    public ?string $id;

    /**
     * Timestamp when the voice clone was created.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * Gender of the voice clone.
     *
     * @var value-of<Gender>|null $gender
     */
    #[Optional(enum: Gender::class, nullable: true)]
    public ?string $gender;

    /**
     * Voice style description. If not explicitly set on upload, falls back to the source design's prompt text.
     */
    #[Optional(nullable: true)]
    public ?string $label;

    /**
     * Language code of the voice clone (ISO 639-1, or the Resemble catalogue code such as `en-US`).
     */
    #[Optional(nullable: true)]
    public ?string $language;

    /**
     * TTS model identifier for the voice clone.
     *
     * @var value-of<ModelID>|null $modelID
     */
    #[Optional('model_id', enum: ModelID::class)]
    public ?string $modelID;

    /**
     * Name of the voice clone.
     */
    #[Optional]
    public ?string $name;

    /**
     * Voice synthesis provider used for this clone.
     *
     * @var value-of<Provider>|null $provider
     */
    #[Optional(enum: Provider::class)]
    public ?string $provider;

    /**
     * List of TTS model identifiers supported by this clone's provider.
     *
     * @var list<string>|null $providerSupportedModels
     */
    #[Optional('provider_supported_models', list: 'string')]
    public ?array $providerSupportedModels;

    /**
     * Provider-specific voice identifier used for TTS synthesis. May differ from the clone UUID depending on the provider and model.
     */
    #[Optional('provider_voice_id', nullable: true)]
    public ?string $providerVoiceID;

    /**
     * Identifies the resource type.
     *
     * @var value-of<RecordType>|null $recordType
     */
    #[Optional('record_type', enum: RecordType::class)]
    public ?string $recordType;

    /**
     * UUID of the source voice design. `null` for clones created from an upload or a voice sample.
     */
    #[Optional('source_voice_design_id', nullable: true)]
    public ?string $sourceVoiceDesignID;

    /**
     * Version of the source voice design used. `null` for clones created from an upload or a voice sample.
     */
    #[Optional('source_voice_design_version', nullable: true)]
    public ?int $sourceVoiceDesignVersion;

    /**
     * Clone status. pending for Ultra clones while on-prem import is in progress, active once ready, failed if verification timed out, expired if not kept alive.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Timestamp when the voice clone was last updated.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

    /**
     * UUID of the voice sample this clone was created from or backs, if any. Becomes `null` when that voice sample is deleted.
     */
    #[Optional('voice_sample_id', nullable: true)]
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
     * @param Omitted|Gender|value-of<Gender>|null $gender
     * @param ModelID|value-of<ModelID>|null $modelID
     * @param Provider|value-of<Provider>|null $provider
     * @param list<string>|null $providerSupportedModels
     * @param RecordType|value-of<RecordType>|null $recordType
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        Omitted|Gender|string|null $gender = Omitted::VALUE,
        string|Omitted|null $label = Omitted::VALUE,
        string|Omitted|null $language = Omitted::VALUE,
        string|Omitted|null $providerVoiceID = Omitted::VALUE,
        string|Omitted|null $sourceVoiceDesignID = Omitted::VALUE,
        int|Omitted|null $sourceVoiceDesignVersion = Omitted::VALUE,
        string|Omitted|null $voiceSampleID = Omitted::VALUE,
        ?string $id = null,
        ?\DateTimeInterface $createdAt = null,
        ModelID|string|null $modelID = null,
        ?string $name = null,
        Provider|string|null $provider = null,
        ?array $providerSupportedModels = null,
        RecordType|string|null $recordType = null,
        Status|string|null $status = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        Omitted::VALUE !== $gender && $self['gender'] = $gender;
        Omitted::VALUE !== $label && $self['label'] = $label;
        Omitted::VALUE !== $language && $self['language'] = $language;
        null !== $modelID && $self['modelID'] = $modelID;
        null !== $name && $self['name'] = $name;
        null !== $provider && $self['provider'] = $provider;
        null !== $providerSupportedModels && $self['providerSupportedModels'] = $providerSupportedModels;
        Omitted::VALUE !== $providerVoiceID && $self['providerVoiceID'] = $providerVoiceID;
        null !== $recordType && $self['recordType'] = $recordType;
        Omitted::VALUE !== $sourceVoiceDesignID && $self['sourceVoiceDesignID'] = $sourceVoiceDesignID;
        Omitted::VALUE !== $sourceVoiceDesignVersion && $self['sourceVoiceDesignVersion'] = $sourceVoiceDesignVersion;
        null !== $status && $self['status'] = $status;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        Omitted::VALUE !== $voiceSampleID && $self['voiceSampleID'] = $voiceSampleID;

        return $self;
    }

    /**
     * Unique identifier for the voice clone.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Timestamp when the voice clone was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Gender of the voice clone.
     *
     * @param Gender|value-of<Gender>|null $gender
     */
    public function withGender(Gender|string|null $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }

    /**
     * Voice style description. If not explicitly set on upload, falls back to the source design's prompt text.
     */
    public function withLabel(?string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * Language code of the voice clone (ISO 639-1, or the Resemble catalogue code such as `en-US`).
     */
    public function withLanguage(?string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * TTS model identifier for the voice clone.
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
     * Name of the voice clone.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Voice synthesis provider used for this clone.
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
     * List of TTS model identifiers supported by this clone's provider.
     *
     * @param list<string> $providerSupportedModels
     */
    public function withProviderSupportedModels(
        array $providerSupportedModels
    ): self {
        $self = clone $this;
        $self['providerSupportedModels'] = $providerSupportedModels;

        return $self;
    }

    /**
     * Provider-specific voice identifier used for TTS synthesis. May differ from the clone UUID depending on the provider and model.
     */
    public function withProviderVoiceID(?string $providerVoiceID): self
    {
        $self = clone $this;
        $self['providerVoiceID'] = $providerVoiceID;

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
     * UUID of the source voice design. `null` for clones created from an upload or a voice sample.
     */
    public function withSourceVoiceDesignID(?string $sourceVoiceDesignID): self
    {
        $self = clone $this;
        $self['sourceVoiceDesignID'] = $sourceVoiceDesignID;

        return $self;
    }

    /**
     * Version of the source voice design used. `null` for clones created from an upload or a voice sample.
     */
    public function withSourceVoiceDesignVersion(
        ?int $sourceVoiceDesignVersion
    ): self {
        $self = clone $this;
        $self['sourceVoiceDesignVersion'] = $sourceVoiceDesignVersion;

        return $self;
    }

    /**
     * Clone status. pending for Ultra clones while on-prem import is in progress, active once ready, failed if verification timed out, expired if not kept alive.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Timestamp when the voice clone was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * UUID of the voice sample this clone was created from or backs, if any. Becomes `null` when that voice sample is deleted.
     */
    public function withVoiceSampleID(?string $voiceSampleID): self
    {
        $self = clone $this;
        $self['voiceSampleID'] = $voiceSampleID;

        return $self;
    }
}
