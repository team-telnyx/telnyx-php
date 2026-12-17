<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\NamespaceListResponse;

use Telnyx\AgentRepos\Namespaces\NamespaceListResponse\Data\Storage;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   createdAt?: \DateTimeInterface|null,
 *   name?: string|null,
 *   region?: string|null,
 *   storage?: null|Storage|value-of<Storage>,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * RFC 3339, UTC.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * the namespace name.
     */
    #[Optional]
    public ?string $name;

    /**
     * empty, "us" or "eu".
     */
    #[Optional]
    public ?string $region;

    /**
     * Where the namespace's repositories are stored. Always `customer`: repositories live in a bucket in the organization's own Telnyx Cloud Storage account.
     *
     * @var value-of<Storage>|null $storage
     */
    #[Optional(enum: Storage::class)]
    public ?string $storage;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Storage|value-of<Storage>|null $storage
     */
    public static function with(
        ?\DateTimeInterface $createdAt = null,
        ?string $name = null,
        ?string $region = null,
        Storage|string|null $storage = null,
    ): self {
        $self = new self;

        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $name && $self['name'] = $name;
        null !== $region && $self['region'] = $region;
        null !== $storage && $self['storage'] = $storage;

        return $self;
    }

    /**
     * RFC 3339, UTC.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * the namespace name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * empty, "us" or "eu".
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * Where the namespace's repositories are stored. Always `customer`: repositories live in a bucket in the organization's own Telnyx Cloud Storage account.
     *
     * @param Storage|value-of<Storage> $storage
     */
    public function withStorage(Storage|string $storage): self
    {
        $self = clone $this;
        $self['storage'] = $storage;

        return $self;
    }
}
