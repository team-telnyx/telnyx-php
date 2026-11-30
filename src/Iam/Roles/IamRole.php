<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Roles\IamRole\RecordType;

/**
 * @phpstan-type IamRoleShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   name: string,
 *   organizationID: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class IamRole implements BaseModel
{
    /** @use SdkModel<IamRoleShape> */
    use SdkModel;

    /**
     * The role's ID.
     */
    #[Required]
    public string $id;

    /**
     * When the role was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * What the role is for.
     */
    #[Required]
    public ?string $description;

    /**
     * The role's name, unique in the organization without regard to case.
     */
    #[Required]
    public string $name;

    /**
     * The organization the role belongs to.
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
     * When the role was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new IamRole()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamRole::with(
     *   id: ...,
     *   createdAt: ...,
     *   description: ...,
     *   name: ...,
     *   organizationID: ...,
     *   recordType: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamRole)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withName(...)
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
        string $id,
        \DateTimeInterface $createdAt,
        ?string $description,
        string $name,
        string $organizationID,
        RecordType|string $recordType,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['name'] = $name;
        $self['organizationID'] = $organizationID;
        $self['recordType'] = $recordType;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The role's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the role was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * What the role is for.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The role's name, unique in the organization without regard to case.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The organization the role belongs to.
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
     * When the role was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
