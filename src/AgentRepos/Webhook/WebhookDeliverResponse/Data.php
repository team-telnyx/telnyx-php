<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Webhook\WebhookDeliverResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   cursor?: string|null, delivered?: int|null, failed?: int|null
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Where the run stopped; empty when there were no events.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * How many events were delivered.
     */
    #[Optional]
    public ?int $delivered;

    /**
     * How many events failed to be delivered.
     */
    #[Optional]
    public ?int $failed;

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
        ?string $cursor = null,
        ?int $delivered = null,
        ?int $failed = null
    ): self {
        $self = new self;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $delivered && $self['delivered'] = $delivered;
        null !== $failed && $self['failed'] = $failed;

        return $self;
    }

    /**
     * Where the run stopped; empty when there were no events.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * How many events were delivered.
     */
    public function withDelivered(int $delivered): self
    {
        $self = clone $this;
        $self['delivered'] = $delivered;

        return $self;
    }

    /**
     * How many events failed to be delivered.
     */
    public function withFailed(int $failed): self
    {
        $self = clone $this;
        $self['failed'] = $failed;

        return $self;
    }
}
