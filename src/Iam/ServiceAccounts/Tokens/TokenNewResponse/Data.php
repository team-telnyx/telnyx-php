<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data\RecordType;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data\Status;

/**
 * @phpstan-type DataShape = array{
 *   id: string,
 *   token: string,
 *   createdAt: \DateTimeInterface,
 *   expiresAt: \DateTimeInterface|null,
 *   lastUsedAt: \DateTimeInterface|null,
 *   name: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   serviceAccountID: string,
 *   status: Status|value-of<Status>,
 *   tags: list<string>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The token's ID, starting with `SAT`.
     */
    #[Required]
    public string $id;

    /**
     * The token's value, `<id>_<secret>`. It is returned only in this response.
     */
    #[Required]
    public string $token;

    /**
     * When the token was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * When the token expires. `null` for a token that never expires.
     */
    #[Required('expires_at')]
    public ?\DateTimeInterface $expiresAt;

    /**
     * When the token last authenticated a request. `null` until it is used.
     */
    #[Required('last_used_at')]
    public ?\DateTimeInterface $lastUsedAt;

    /**
     * The token's name, unique among the service account's tokens.
     */
    #[Required]
    public string $name;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * The service account the token belongs to.
     */
    #[Required('service_account_id')]
    public string $serviceAccountID;

    /**
     * `inactive` once the token is deactivated, and `expired` once its `expires_at` has passed.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Labels for grouping and filtering tokens.
     *
     * @var list<string> $tags
     */
    #[Required(list: 'string')]
    public array $tags;

    /**
     * When the token was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   id: ...,
     *   token: ...,
     *   createdAt: ...,
     *   expiresAt: ...,
     *   lastUsedAt: ...,
     *   name: ...,
     *   recordType: ...,
     *   serviceAccountID: ...,
     *   status: ...,
     *   tags: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withID(...)
     *   ->withToken(...)
     *   ->withCreatedAt(...)
     *   ->withExpiresAt(...)
     *   ->withLastUsedAt(...)
     *   ->withName(...)
     *   ->withRecordType(...)
     *   ->withServiceAccountID(...)
     *   ->withStatus(...)
     *   ->withTags(...)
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
     * @param Status|value-of<Status> $status
     * @param list<string> $tags
     */
    public static function with(
        string $id,
        string $token,
        \DateTimeInterface $createdAt,
        ?\DateTimeInterface $expiresAt,
        ?\DateTimeInterface $lastUsedAt,
        string $name,
        RecordType|string $recordType,
        string $serviceAccountID,
        Status|string $status,
        array $tags,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['token'] = $token;
        $self['createdAt'] = $createdAt;
        $self['expiresAt'] = $expiresAt;
        $self['lastUsedAt'] = $lastUsedAt;
        $self['name'] = $name;
        $self['recordType'] = $recordType;
        $self['serviceAccountID'] = $serviceAccountID;
        $self['status'] = $status;
        $self['tags'] = $tags;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The token's ID, starting with `SAT`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The token's value, `<id>_<secret>`. It is returned only in this response.
     */
    public function withToken(string $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }

    /**
     * When the token was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * When the token expires. `null` for a token that never expires.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * When the token last authenticated a request. `null` until it is used.
     */
    public function withLastUsedAt(?\DateTimeInterface $lastUsedAt): self
    {
        $self = clone $this;
        $self['lastUsedAt'] = $lastUsedAt;

        return $self;
    }

    /**
     * The token's name, unique among the service account's tokens.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
     * The service account the token belongs to.
     */
    public function withServiceAccountID(string $serviceAccountID): self
    {
        $self = clone $this;
        $self['serviceAccountID'] = $serviceAccountID;

        return $self;
    }

    /**
     * `inactive` once the token is deactivated, and `expired` once its `expires_at` has passed.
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
     * Labels for grouping and filtering tokens.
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
     * When the token was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
