<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Settings\IamSettings\RecordType;

/**
 * @phpstan-type IamSettingsShape = array{
 *   enabled: bool,
 *   organizationID: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   updatedAt: \DateTimeInterface|null,
 * }
 */
final class IamSettings implements BaseModel
{
    /** @use SdkModel<IamSettingsShape> */
    use SdkModel;

    /**
     * Whether IAM is enabled, so that granted roles decide what the organization's users and service accounts may do.
     */
    #[Required]
    public bool $enabled;

    /**
     * The organization the settings belong to.
     */
    #[Required('organization_id')]
    public string $organizationID;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * When the settings were last changed. `null` until they are first changed.
     */
    #[Required('updated_at')]
    public ?\DateTimeInterface $updatedAt;

    /**
     * `new IamSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamSettings::with(
     *   enabled: ..., organizationID: ..., recordType: ..., updatedAt: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamSettings)
     *   ->withEnabled(...)
     *   ->withOrganizationID(...)
     *   ->withRecordType(...)
     *   ->withUpdatedAt(...)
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
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        bool $enabled,
        string $organizationID,
        RecordType|string $recordType,
        ?\DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['enabled'] = $enabled;
        $self['organizationID'] = $organizationID;
        $self['recordType'] = $recordType;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Whether IAM is enabled, so that granted roles decide what the organization's users and service accounts may do.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * The organization the settings belong to.
     */
    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * Identifies the type of the resource.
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
     * When the settings were last changed. `null` until they are first changed.
     */
    public function withUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
