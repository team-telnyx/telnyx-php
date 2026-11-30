<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Returns the exec: `status`, `exit_code` and `reason`. With `wait`, it's a long-poll: it returns as soon as the exec has ended, or after at most 10 s, always with `200`; call again until `status` is `exited`, `failed` or `terminated`. If the sandbox can't answer, you get the last known state.
 *
 * @see Telnyx\Services\AI\Sandboxes\ExecsService::retrieve()
 *
 * @phpstan-type ExecRetrieveParamsShape = array{
 *   sandboxID: string, wait?: int|null
 * }
 */
final class ExecRetrieveParams implements BaseModel
{
    /** @use SdkModel<ExecRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $sandboxID;

    /**
     * Seconds to wait for the exec to end. `0` (default) returns at once; the server waits at most 10 s and clamps larger values.
     */
    #[Optional]
    public ?int $wait;

    /**
     * `new ExecRetrieveParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ExecRetrieveParams::with(sandboxID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ExecRetrieveParams)->withSandboxID(...)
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
    public static function with(string $sandboxID, ?int $wait = null): self
    {
        $self = new self;

        $self['sandboxID'] = $sandboxID;

        null !== $wait && $self['wait'] = $wait;

        return $self;
    }

    public function withSandboxID(string $sandboxID): self
    {
        $self = clone $this;
        $self['sandboxID'] = $sandboxID;

        return $self;
    }

    /**
     * Seconds to wait for the exec to end. `0` (default) returns at once; the server waits at most 10 s and clamps larger values.
     */
    public function withWait(int $wait): self
    {
        $self = clone $this;
        $self['wait'] = $wait;

        return $self;
    }
}
