<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists your organization's sandboxes, newest first. Without `state`, only non-terminated sandboxes are listed; add `state=terminated` for finished ones. Filter by exact `name`, or by tags with `tag[<key>]=<value>`; every given tag must match.
 *
 * Terminated sandboxes stay readable for at least 30 days.
 *
 * @see Telnyx\Services\AI\SandboxesService::list()
 *
 * @phpstan-type SandboxListParamsShape = array{
 *   name?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   state?: list<SandboxState|value-of<SandboxState>>|null,
 *   tag?: array<string,string>|null,
 * }
 */
final class SandboxListParams implements BaseModel
{
    /** @use SdkModel<SandboxListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Exact sandbox name.
     */
    #[Optional]
    public ?string $name;

    /**
     * Page number (1-based).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Number of items per page (max 100).
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * One or more states (repeat the parameter). Without it, only non-terminated sandboxes are listed.
     *
     * @var list<value-of<SandboxState>>|null $state
     */
    #[Optional(list: SandboxState::class)]
    public ?array $state;

    /**
     * Filter by tags: `tag[<key>]=<value>`, repeatable; every given tag must match.
     *
     * @var array<string,string>|null $tag
     */
    #[Optional(map: 'string')]
    public ?array $tag;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<SandboxState|value-of<SandboxState>>|null $state
     * @param array<string,string>|null $tag
     */
    public static function with(
        ?string $name = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $state = null,
        ?array $tag = null,
    ): self {
        $self = new self;

        null !== $name && $self['name'] = $name;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $state && $self['state'] = $state;
        null !== $tag && $self['tag'] = $tag;

        return $self;
    }

    /**
     * Exact sandbox name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Page number (1-based).
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Number of items per page (max 100).
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * One or more states (repeat the parameter). Without it, only non-terminated sandboxes are listed.
     *
     * @param list<SandboxState|value-of<SandboxState>> $state
     */
    public function withState(array $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }

    /**
     * Filter by tags: `tag[<key>]=<value>`, repeatable; every given tag must match.
     *
     * @param array<string,string> $tag
     */
    public function withTag(array $tag): self
    {
        $self = clone $this;
        $self['tag'] = $tag;

        return $self;
    }
}
