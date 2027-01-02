<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Usage\UsageListResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   bytes?: int|null,
 *   namespaces?: int|null,
 *   objectFiles?: int|null,
 *   repos?: int|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * How many bytes of object files the organization stores.
     */
    #[Optional]
    public ?int $bytes;

    /**
     * How many namespaces the organization has.
     */
    #[Optional]
    public ?int $namespaces;

    /**
     * How many object files the organization stores; files shared with a fork are one file.
     */
    #[Optional('object_files')]
    public ?int $objectFiles;

    /**
     * How many repositories the organization has.
     */
    #[Optional]
    public ?int $repos;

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
        ?int $bytes = null,
        ?int $namespaces = null,
        ?int $objectFiles = null,
        ?int $repos = null,
    ): self {
        $self = new self;

        null !== $bytes && $self['bytes'] = $bytes;
        null !== $namespaces && $self['namespaces'] = $namespaces;
        null !== $objectFiles && $self['objectFiles'] = $objectFiles;
        null !== $repos && $self['repos'] = $repos;

        return $self;
    }

    /**
     * How many bytes of object files the organization stores.
     */
    public function withBytes(int $bytes): self
    {
        $self = clone $this;
        $self['bytes'] = $bytes;

        return $self;
    }

    /**
     * How many namespaces the organization has.
     */
    public function withNamespaces(int $namespaces): self
    {
        $self = clone $this;
        $self['namespaces'] = $namespaces;

        return $self;
    }

    /**
     * How many object files the organization stores; files shared with a fork are one file.
     */
    public function withObjectFiles(int $objectFiles): self
    {
        $self = clone $this;
        $self['objectFiles'] = $objectFiles;

        return $self;
    }

    /**
     * How many repositories the organization has.
     */
    public function withRepos(int $repos): self
    {
        $self = clone $this;
        $self['repos'] = $repos;

        return $self;
    }
}
