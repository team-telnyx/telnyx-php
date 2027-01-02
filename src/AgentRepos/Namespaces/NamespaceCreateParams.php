<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams\Storage;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Creates a namespace, a named group of repositories, in the organization. Names are 2 to 63 characters of letters, digits, `.`, `_` and `-`, start with a letter or digit, and are unique within the organization. Creating a repository in a namespace that does not exist also creates it.
 *
 * @see Telnyx\Services\AgentRepos\NamespacesService::create()
 *
 * @phpstan-type NamespaceCreateParamsShape = array{
 *   namespace: string,
 *   region?: string|null,
 *   storage?: null|Storage|value-of<Storage>,
 * }
 */
final class NamespaceCreateParams implements BaseModel
{
    /** @use SdkModel<NamespaceCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * the name of the namespace to create.
     */
    #[Required]
    public string $namespace;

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

    /**
     * `new NamespaceCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * NamespaceCreateParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new NamespaceCreateParams)->withNamespace(...)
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
     * @param Storage|value-of<Storage>|null $storage
     */
    public static function with(
        string $namespace,
        ?string $region = null,
        Storage|string|null $storage = null
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;

        null !== $region && $self['region'] = $region;
        null !== $storage && $self['storage'] = $storage;

        return $self;
    }

    /**
     * the name of the namespace to create.
     */
    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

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
