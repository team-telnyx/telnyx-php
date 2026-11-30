<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Stdin;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Sends EOF to the stdin of the sandbox's main process, as the attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting from the attach WebSocket never sends EOF. Closing it twice changes nothing.
 *
 * @see Telnyx\Services\AI\Sandboxes\StdinService::close()
 *
 * @phpstan-type StdinCloseParamsShape = array{idempotencyKey?: string|null}
 */
final class StdinCloseParams implements BaseModel
{
    /** @use SdkModel<StdinCloseParamsShape> */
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
