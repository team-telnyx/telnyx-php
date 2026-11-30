<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Long-poll: returns as soon as the sandbox is `terminated`, or after at most 10 s, whichever comes first, always with `200` and the sandbox as it is then. If `state` isn't `terminated` yet, call again. This is how you wait for a long-running sandbox without holding one connection open.
 *
 * @see Telnyx\Services\AI\SandboxesService::retrieveWait()
 *
 * @phpstan-type SandboxRetrieveWaitParamsShape = array{timeout?: int|null}
 */
final class SandboxRetrieveWaitParams implements BaseModel
{
    /** @use SdkModel<SandboxRetrieveWaitParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Seconds to wait. The server waits at most 10 s; larger values are clamped. `0` returns at once.
     */
    #[Optional]
    public ?int $timeout;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?int $timeout = null): self
    {
        $self = new self;

        null !== $timeout && $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * Seconds to wait. The server waits at most 10 s; larger values are clamped. `0` returns at once.
     */
    public function withTimeout(int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }
}
