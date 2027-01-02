<?php

declare(strict_types=1);

namespace Telnyx\Storage\Sqldbs;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Storage\Sqldbs\SqlDatabase\Status;

/**
 * @phpstan-type SqlDatabaseShape = array{
 *   id?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   name?: string|null,
 *   recordType?: string|null,
 *   region?: string|null,
 *   status?: null|Status|value-of<Status>,
 *   storageRegion?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class SqlDatabase implements BaseModel
{
    /** @use SdkModel<SqlDatabaseShape> */
    use SdkModel;

    #[Optional]
    public ?string $id;

    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    #[Optional]
    public ?string $name;

    #[Optional('record_type')]
    public ?string $recordType;

    /**
     * Region hosting the database, set at creation. Absent for databases hosted in the platform's default region.
     */
    #[Optional]
    public ?string $region;

    /**
     * Provisioning status. A database is usable once `status` is `provision_ok`. Once deletion completes, the database no longer appears in the API.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Region holding the database's artifacts (export dumps and import upload slots), mapped from `region` at create. Present only when `region` is set.
     */
    #[Optional('storage_region')]
    public ?string $storageRegion;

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
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        ?string $id = null,
        ?\DateTimeInterface $createdAt = null,
        ?string $name = null,
        ?string $recordType = null,
        ?string $region = null,
        Status|string|null $status = null,
        ?string $storageRegion = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $name && $self['name'] = $name;
        null !== $recordType && $self['recordType'] = $recordType;
        null !== $region && $self['region'] = $region;
        null !== $status && $self['status'] = $status;
        null !== $storageRegion && $self['storageRegion'] = $storageRegion;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withRecordType(string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * Region hosting the database, set at creation. Absent for databases hosted in the platform's default region.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * Provisioning status. A database is usable once `status` is `provision_ok`. Once deletion completes, the database no longer appears in the API.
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
     * Region holding the database's artifacts (export dumps and import upload slots), mapped from `region` at create. Present only when `region` is set.
     */
    public function withStorageRegion(string $storageRegion): self
    {
        $self = clone $this;
        $self['storageRegion'] = $storageRegion;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
