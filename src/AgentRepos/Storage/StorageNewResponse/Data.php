<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Storage\StorageNewResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   kind: string,
 *   bucket?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   createdBy?: string|null,
 *   region?: string|null,
 *   verifiedAt?: \DateTimeInterface|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Always `customer`: a bucket in the organization's own Telnyx Cloud Storage account.
     */
    #[Required]
    public string $kind;

    /**
     * The name of the customer bucket.
     */
    #[Optional]
    public ?string $bucket;

    /**
     * When the customer storage was first set; the same as verified_at on the first set.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * `service` when Agent Repos created the bucket, or `customer` when the organization named one.
     */
    #[Optional('created_by')]
    public ?string $createdBy;

    /**
     * The Telnyx Cloud Storage region of the customer bucket.
     */
    #[Optional]
    public ?string $region;

    /**
     * When the bucket passed the probe, as the request was handled.
     */
    #[Optional('verified_at')]
    public ?\DateTimeInterface $verifiedAt;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(kind: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withKind(...)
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
     */
    public static function with(
        string $kind,
        ?string $bucket = null,
        ?\DateTimeInterface $createdAt = null,
        ?string $createdBy = null,
        ?string $region = null,
        ?\DateTimeInterface $verifiedAt = null,
    ): self {
        $self = new self;

        $self['kind'] = $kind;

        null !== $bucket && $self['bucket'] = $bucket;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $createdBy && $self['createdBy'] = $createdBy;
        null !== $region && $self['region'] = $region;
        null !== $verifiedAt && $self['verifiedAt'] = $verifiedAt;

        return $self;
    }

    /**
     * Always `customer`: a bucket in the organization's own Telnyx Cloud Storage account.
     */
    public function withKind(string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    /**
     * The name of the customer bucket.
     */
    public function withBucket(string $bucket): self
    {
        $self = clone $this;
        $self['bucket'] = $bucket;

        return $self;
    }

    /**
     * When the customer storage was first set; the same as verified_at on the first set.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * `service` when Agent Repos created the bucket, or `customer` when the organization named one.
     */
    public function withCreatedBy(string $createdBy): self
    {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * The Telnyx Cloud Storage region of the customer bucket.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * When the bucket passed the probe, as the request was handled.
     */
    public function withVerifiedAt(\DateTimeInterface $verifiedAt): self
    {
        $self = clone $this;
        $self['verifiedAt'] = $verifiedAt;

        return $self;
    }
}
