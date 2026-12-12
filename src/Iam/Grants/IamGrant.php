<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Grants\IamGrant\PrincipalType;
use Telnyx\Iam\Grants\IamGrant\RecordType;

/**
 * @phpstan-type IamGrantShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   organizationID: string,
 *   principalID: string,
 *   principalType: PrincipalType|value-of<PrincipalType>,
 *   recordType: RecordType|value-of<RecordType>,
 *   roleID: string,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class IamGrant implements BaseModel
{
    /** @use SdkModel<IamGrantShape> */
    use SdkModel;

    /**
     * The grant's ID.
     */
    #[Required]
    public string $id;

    /**
     * When the grant was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The organization the grant belongs to.
     */
    #[Required('organization_id')]
    public string $organizationID;

    /**
     * The ID of the user, service account, or Mission Control organization group (UUID from `GET /v2/organizations/groups`), in lower case as the API returns it.
     */
    #[Required('principal_id')]
    public string $principalID;

    /**
     * Whether the principal is a user, a service account, or a group.
     *
     * @var value-of<PrincipalType> $principalType
     */
    #[Required('principal_type', enum: PrincipalType::class)]
    public string $principalType;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * The granted role.
     */
    #[Required('role_id')]
    public string $roleID;

    /**
     * When the grant was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new IamGrant()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamGrant::with(
     *   id: ...,
     *   createdAt: ...,
     *   organizationID: ...,
     *   principalID: ...,
     *   principalType: ...,
     *   recordType: ...,
     *   roleID: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamGrant)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withOrganizationID(...)
     *   ->withPrincipalID(...)
     *   ->withPrincipalType(...)
     *   ->withRecordType(...)
     *   ->withRoleID(...)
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
     * @param PrincipalType|value-of<PrincipalType> $principalType
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        string $organizationID,
        string $principalID,
        PrincipalType|string $principalType,
        RecordType|string $recordType,
        string $roleID,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['organizationID'] = $organizationID;
        $self['principalID'] = $principalID;
        $self['principalType'] = $principalType;
        $self['recordType'] = $recordType;
        $self['roleID'] = $roleID;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The grant's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the grant was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The organization the grant belongs to.
     */
    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * The ID of the user, service account, or Mission Control organization group (UUID from `GET /v2/organizations/groups`), in lower case as the API returns it.
     */
    public function withPrincipalID(string $principalID): self
    {
        $self = clone $this;
        $self['principalID'] = $principalID;

        return $self;
    }

    /**
     * Whether the principal is a user, a service account, or a group.
     *
     * @param PrincipalType|value-of<PrincipalType> $principalType
     */
    public function withPrincipalType(PrincipalType|string $principalType): self
    {
        $self = clone $this;
        $self['principalType'] = $principalType;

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
     * The granted role.
     */
    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * When the grant was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
