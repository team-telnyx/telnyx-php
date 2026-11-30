<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs\Stdin;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Sends EOF to the exec's stdin, as the exec attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting never sends EOF; a process reading stdin keeps waiting until you call this. Closing it twice, or on an exec that ended, changes nothing.
 *
 * An exec still `starting` is started first. While your organization's sandboxes are disabled, that's refused with `sandboxes_disabled`.
 *
 * @see Telnyx\Services\AI\Sandboxes\Execs\StdinService::close()
 *
 * @phpstan-type StdinCloseParamsShape = array{
 *   sandboxID: string, idempotencyKey?: string|null
 * }
 */
final class StdinCloseParams implements BaseModel
{
    /** @use SdkModel<StdinCloseParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $sandboxID;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new StdinCloseParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StdinCloseParams::with(sandboxID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StdinCloseParams)->withSandboxID(...)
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
        string $sandboxID,
        ?string $idempotencyKey = null
    ): self {
        $self = new self;

        $self['sandboxID'] = $sandboxID;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withSandboxID(string $sandboxID): self
    {
        $self = clone $this;
        $self['sandboxID'] = $sandboxID;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
