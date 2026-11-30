<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\APIKeys\IamAPIKey\RecordType;
use Telnyx\Iam\APIKeys\IamAPIKey\Status;

/**
 * @phpstan-type IamAPIKeyShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   expiresAt: \DateTimeInterface|null,
 *   lastUsedAt: \DateTimeInterface|null,
 *   organizationID: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   status: Status|value-of<Status>,
 *   tags: list<string>,
 *   updatedAt: \DateTimeInterface,
 *   userID: string,
 * }
 */
final class IamAPIKey implements BaseModel
{
    /** @use SdkModel<IamAPIKeyShape> */
    use SdkModel;

    /**
     * The API key's ID, starting with `KEY`. It is the part of the key before the `_`.
     */
    #[Required]
    public string $id;

    /**
     * When the key was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * When the key expires. `null` for a key that never expires.
     */
    #[Required('expires_at')]
    public ?\DateTimeInterface $expiresAt;

    /**
     * When the key last authenticated a request. `null` until it is used.
     */
    #[Required('last_used_at')]
    public ?\DateTimeInterface $lastUsedAt;

    /**
     * The organization the key belongs to.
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
     * The key's status.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Labels the key's user set on it.
     *
     * @var list<string> $tags
     */
    #[Required(list: 'string')]
    public array $tags;

    /**
     * When the key was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * The user the key belongs to.
     */
    #[Required('user_id')]
    public string $userID;

    /**
     * `new IamAPIKey()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamAPIKey::with(
     *   id: ...,
     *   createdAt: ...,
     *   expiresAt: ...,
     *   lastUsedAt: ...,
     *   organizationID: ...,
     *   recordType: ...,
     *   status: ...,
     *   tags: ...,
     *   updatedAt: ...,
     *   userID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamAPIKey)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withExpiresAt(...)
     *   ->withLastUsedAt(...)
     *   ->withOrganizationID(...)
     *   ->withRecordType(...)
     *   ->withStatus(...)
     *   ->withTags(...)
     *   ->withUpdatedAt(...)
     *   ->withUserID(...)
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
     * @param Status|value-of<Status> $status
     * @param list<string> $tags
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        ?\DateTimeInterface $expiresAt,
        ?\DateTimeInterface $lastUsedAt,
        string $organizationID,
        RecordType|string $recordType,
        Status|string $status,
        array $tags,
        \DateTimeInterface $updatedAt,
        string $userID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['expiresAt'] = $expiresAt;
        $self['lastUsedAt'] = $lastUsedAt;
        $self['organizationID'] = $organizationID;
        $self['recordType'] = $recordType;
        $self['status'] = $status;
        $self['tags'] = $tags;
        $self['updatedAt'] = $updatedAt;
        $self['userID'] = $userID;

        return $self;
    }

    /**
     * The API key's ID, starting with `KEY`. It is the part of the key before the `_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the key was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * When the key expires. `null` for a key that never expires.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * When the key last authenticated a request. `null` until it is used.
     */
    public function withLastUsedAt(?\DateTimeInterface $lastUsedAt): self
    {
        $self = clone $this;
        $self['lastUsedAt'] = $lastUsedAt;

        return $self;
    }

    /**
     * The organization the key belongs to.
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
     * The key's status.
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
     * Labels the key's user set on it.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * When the key was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The user the key belongs to.
     */
    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
