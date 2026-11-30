<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount\RecordType;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount\Status;

/**
 * @phpstan-type IamServiceAccountShape = array{
 *   id: string,
 *   actionIDs: list<string>,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   name: string,
 *   organizationID: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   roleIDs: list<string>,
 *   status: Status|value-of<Status>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class IamServiceAccount implements BaseModel
{
    /** @use SdkModel<IamServiceAccountShape> */
    use SdkModel;

    /**
     * The service account's ID.
     */
    #[Required]
    public string $id;

    /**
     * Actions the service account holds directly, from before IAM. They no longer apply once the organization has enabled IAM.
     *
     * @var list<string> $actionIDs
     */
    #[Required('action_ids', list: 'string')]
    public array $actionIDs;

    /**
     * When the service account was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * What the service account is for.
     */
    #[Required]
    public ?string $description;

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    #[Required]
    public string $name;

    /**
     * The organization the service account belongs to.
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
     * Telnyx roles the service account holds directly, from before IAM. These are not IAM roles, and they no longer apply once the organization has enabled IAM.
     *
     * @var list<string> $roleIDs
     */
    #[Required('role_ids', list: 'string')]
    public array $roleIDs;

    /**
     * `inactive` once the service account is disabled. Its tokens authenticate only while it is `active`.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * When the service account was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new IamServiceAccount()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamServiceAccount::with(
     *   id: ...,
     *   actionIDs: ...,
     *   createdAt: ...,
     *   description: ...,
     *   name: ...,
     *   organizationID: ...,
     *   recordType: ...,
     *   roleIDs: ...,
     *   status: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamServiceAccount)
     *   ->withID(...)
     *   ->withActionIDs(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withName(...)
     *   ->withOrganizationID(...)
     *   ->withRecordType(...)
     *   ->withRoleIDs(...)
     *   ->withStatus(...)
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
     * @param list<string> $actionIDs
     * @param RecordType|value-of<RecordType> $recordType
     * @param list<string> $roleIDs
     * @param Status|value-of<Status> $status
     */
    public static function with(
        string $id,
        array $actionIDs,
        \DateTimeInterface $createdAt,
        ?string $description,
        string $name,
        string $organizationID,
        RecordType|string $recordType,
        array $roleIDs,
        Status|string $status,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actionIDs'] = $actionIDs;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['name'] = $name;
        $self['organizationID'] = $organizationID;
        $self['recordType'] = $recordType;
        $self['roleIDs'] = $roleIDs;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The service account's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Actions the service account holds directly, from before IAM. They no longer apply once the organization has enabled IAM.
     *
     * @param list<string> $actionIDs
     */
    public function withActionIDs(array $actionIDs): self
    {
        $self = clone $this;
        $self['actionIDs'] = $actionIDs;

        return $self;
    }

    /**
     * When the service account was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * What the service account is for.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The organization the service account belongs to.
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
     * Telnyx roles the service account holds directly, from before IAM. These are not IAM roles, and they no longer apply once the organization has enabled IAM.
     *
     * @param list<string> $roleIDs
     */
    public function withRoleIDs(array $roleIDs): self
    {
        $self = clone $this;
        $self['roleIDs'] = $roleIDs;

        return $self;
    }

    /**
     * `inactive` once the service account is disabled. Its tokens authenticate only while it is `active`.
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
     * When the service account was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
