<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\ExecKillParams\Signal;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Sends a signal to the exec's process group (default `SIGKILL`). It's asynchronous: the response shows the exec as it is right after; with `SIGKILL` it ends shortly after with `status` `exited` and `exit_code` 137 (128 + the signal number). Signalling an exec that already ended changes nothing.
 *
 * An exec still `starting` can only be cancelled: `SIGKILL` makes sure the command never runs (it ends `failed` with reason `cancelled`); another signal gets `exec_not_started`. Retry once it's `running`.
 *
 * With an `Idempotency-Key`, a retry replays the first answer. Two overlapping requests with the same key may both deliver the signal.
 *
 * @see Telnyx\Services\AI\Sandboxes\ExecsService::kill()
 *
 * @phpstan-type ExecKillParamsShape = array{
 *   sandboxID: string,
 *   signal?: null|Signal|value-of<Signal>,
 *   idempotencyKey?: string|null,
 * }
 */
final class ExecKillParams implements BaseModel
{
    /** @use SdkModel<ExecKillParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $sandboxID;

    /**
     * Default `SIGKILL`.
     *
     * @var value-of<Signal>|null $signal
     */
    #[Optional(enum: Signal::class)]
    public ?string $signal;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new ExecKillParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ExecKillParams::with(sandboxID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ExecKillParams)->withSandboxID(...)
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
     * @param Signal|value-of<Signal>|null $signal
     */
    public static function with(
        string $sandboxID,
        Signal|string|null $signal = null,
        ?string $idempotencyKey = null,
    ): self {
        $self = new self;

        $self['sandboxID'] = $sandboxID;

        null !== $signal && $self['signal'] = $signal;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withSandboxID(string $sandboxID): self
    {
        $self = clone $this;
        $self['sandboxID'] = $sandboxID;

        return $self;
    }

    /**
     * Default `SIGKILL`.
     *
     * @param Signal|value-of<Signal> $signal
     */
    public function withSignal(Signal|string $signal): self
    {
        $self = clone $this;
        $self['signal'] = $signal;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
