<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\AgentRepoGetEventsResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   id?: string|null,
 *   namespace?: string|null,
 *   occurredAt?: \DateTimeInterface|null,
 *   payload?: array<string,mixed>|null,
 *   repo?: string|null,
 *   type?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The event id, for example evt_test0000000000000000000000.
     */
    #[Optional]
    public ?string $id;

    /**
     * The namespace the event is about.
     */
    #[Optional]
    public ?string $namespace;

    /**
     * When the event happened.
     */
    #[Optional('occurred_at')]
    public ?\DateTimeInterface $occurredAt;

    /**
     * Type-specific details of the event.
     *
     * @var array<string,mixed>|null $payload
     */
    #[Optional(map: 'mixed')]
    public ?array $payload;

    /**
     * The repository the event is about.
     */
    #[Optional]
    public ?string $repo;

    /**
     * What happened, for example repo.pushed.
     */
    #[Optional]
    public ?string $type;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,mixed>|null $payload
     */
    public static function with(
        ?string $id = null,
        ?string $namespace = null,
        ?\DateTimeInterface $occurredAt = null,
        ?array $payload = null,
        ?string $repo = null,
        ?string $type = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $namespace && $self['namespace'] = $namespace;
        null !== $occurredAt && $self['occurredAt'] = $occurredAt;
        null !== $payload && $self['payload'] = $payload;
        null !== $repo && $self['repo'] = $repo;
        null !== $type && $self['type'] = $type;

        return $self;
    }

    /**
     * The event id, for example evt_test0000000000000000000000.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The namespace the event is about.
     */
    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * When the event happened.
     */
    public function withOccurredAt(\DateTimeInterface $occurredAt): self
    {
        $self = clone $this;
        $self['occurredAt'] = $occurredAt;

        return $self;
    }

    /**
     * Type-specific details of the event.
     *
     * @param array<string,mixed> $payload
     */
    public function withPayload(array $payload): self
    {
        $self = clone $this;
        $self['payload'] = $payload;

        return $self;
    }

    /**
     * The repository the event is about.
     */
    public function withRepo(string $repo): self
    {
        $self = clone $this;
        $self['repo'] = $repo;

        return $self;
    }

    /**
     * What happened, for example repo.pushed.
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
