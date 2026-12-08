<?php

declare(strict_types=1);

namespace Telnyx\PortingOrders\PortingOrderGetRequirementsResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\PortingOrders\PortingOrderGetRequirementsResponse\Data\FieldType;
use Telnyx\PortingOrders\PortingOrderGetRequirementsResponse\Data\RequirementStatus;
use Telnyx\PortingOrders\PortingOrderGetRequirementsResponse\Data\RequirementType;

/**
 * @phpstan-import-type RequirementTypeShape from \Telnyx\PortingOrders\PortingOrderGetRequirementsResponse\Data\RequirementType
 *
 * @phpstan-type DataShape = array{
 *   fieldType?: null|FieldType|value-of<FieldType>,
 *   fieldValue?: string|null,
 *   missing?: bool|null,
 *   recordType?: string|null,
 *   required?: bool|null,
 *   requirementStatus?: null|RequirementStatus|value-of<RequirementStatus>,
 *   requirementType?: null|RequirementType|RequirementTypeShape,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Type of value expected on field_value field.
     *
     * @var value-of<FieldType>|null $fieldType
     */
    #[Optional('field_type', enum: FieldType::class)]
    public ?string $fieldType;

    /**
     * Satisfying value for this requirement: the associated document's ID for document requirements, the caller-provided text (for example an account number) for textual requirements, or null for action requirements. Null, empty, or whitespace-only while the requirement is missing.
     */
    #[Optional('field_value', nullable: true)]
    public ?string $fieldValue;

    /**
     * True when a required requirement is still in requirement-info-pending status with no usable field value (null, empty, or whitespace-only). Bypassed requirements (required: false) are never missing.
     */
    #[Optional]
    public ?bool $missing;

    /**
     * Identifies the type of the resource.
     */
    #[Optional('record_type')]
    public ?string $recordType;

    /**
     * Whether the requirement must be satisfied before the porting order can be submitted.
     */
    #[Optional]
    public ?bool $required;

    /**
     * Status of the requirement.
     *
     * @var value-of<RequirementStatus>|null $requirementStatus
     */
    #[Optional('requirement_status', enum: RequirementStatus::class)]
    public ?string $requirementStatus;

    /**
     * Identifies the requirement type that meets this requirement.
     */
    #[Optional('requirement_type')]
    public ?RequirementType $requirementType;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param FieldType|value-of<FieldType>|null $fieldType
     * @param RequirementStatus|value-of<RequirementStatus>|null $requirementStatus
     * @param RequirementType|RequirementTypeShape|null $requirementType
     */
    public static function with(
        string|Omitted|null $fieldValue = Omitted::VALUE,
        FieldType|string|null $fieldType = null,
        ?bool $missing = null,
        ?string $recordType = null,
        ?bool $required = null,
        RequirementStatus|string|null $requirementStatus = null,
        RequirementType|array|null $requirementType = null,
    ): self {
        $self = new self;

        null !== $fieldType && $self['fieldType'] = $fieldType;
        Omitted::VALUE !== $fieldValue && $self['fieldValue'] = $fieldValue;
        null !== $missing && $self['missing'] = $missing;
        null !== $recordType && $self['recordType'] = $recordType;
        null !== $required && $self['required'] = $required;
        null !== $requirementStatus && $self['requirementStatus'] = $requirementStatus;
        null !== $requirementType && $self['requirementType'] = $requirementType;

        return $self;
    }

    /**
     * Type of value expected on field_value field.
     *
     * @param FieldType|value-of<FieldType> $fieldType
     */
    public function withFieldType(FieldType|string $fieldType): self
    {
        $self = clone $this;
        $self['fieldType'] = $fieldType;

        return $self;
    }

    /**
     * Satisfying value for this requirement: the associated document's ID for document requirements, the caller-provided text (for example an account number) for textual requirements, or null for action requirements. Null, empty, or whitespace-only while the requirement is missing.
     */
    public function withFieldValue(?string $fieldValue): self
    {
        $self = clone $this;
        $self['fieldValue'] = $fieldValue;

        return $self;
    }

    /**
     * True when a required requirement is still in requirement-info-pending status with no usable field value (null, empty, or whitespace-only). Bypassed requirements (required: false) are never missing.
     */
    public function withMissing(bool $missing): self
    {
        $self = clone $this;
        $self['missing'] = $missing;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     */
    public function withRecordType(string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * Whether the requirement must be satisfied before the porting order can be submitted.
     */
    public function withRequired(bool $required): self
    {
        $self = clone $this;
        $self['required'] = $required;

        return $self;
    }

    /**
     * Status of the requirement.
     *
     * @param RequirementStatus|value-of<RequirementStatus> $requirementStatus
     */
    public function withRequirementStatus(
        RequirementStatus|string $requirementStatus
    ): self {
        $self = clone $this;
        $self['requirementStatus'] = $requirementStatus;

        return $self;
    }

    /**
     * Identifies the requirement type that meets this requirement.
     *
     * @param RequirementType|RequirementTypeShape $requirementType
     */
    public function withRequirementType(
        RequirementType|array $requirementType
    ): self {
        $self = clone $this;
        $self['requirementType'] = $requirementType;

        return $self;
    }
}
