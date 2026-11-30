<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Stops the sandbox. A queued or preparing sandbox is cancelled at once. A sandbox that has been placed is stopped asynchronously: its processes get `SIGTERM`, then `SIGKILL` if they're still running after a grace period, and it reaches `terminated` with `termination_reason: terminated_by_user` and the main process's `exit_code` if it ran. The response shows the sandbox as it is now; use `GET /ai/sandboxes/{sandbox_id}/wait` to see it end.
 *
 * If the sandbox already ended on its own, its own reason stays. Terminating a terminated sandbox succeeds and changes nothing.
 *
 * @see Telnyx\Services\AI\SandboxesService::terminate()
 *
 * @phpstan-type SandboxTerminateParamsShape = array{idempotencyKey?: string|null}
 */
final class SandboxTerminateParams implements BaseModel
{
    /** @use SdkModel<SandboxTerminateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $idempotencyKey;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $idempotencyKey = null): self
    {
        $self = new self;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
