<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Starts a command inside a running sandbox and returns the exec at once: `running`, or `exited` with its `exit_code` if it already finished. It doesn't wait for the command or stream its output: attach to the exec's WebSocket for its output and stdin, or wait for the exit code with `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}?wait=…`.
 *
 * If the sandbox can't confirm the start within a few seconds (it may still be starting up), the exec comes back `starting`, and the start completes in the background: follow it with `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}`. A start that can't be confirmed within 5 minutes ends `failed` with reason `agent_unavailable`.
 *
 * The process keeps running when you disconnect. It uses the sandbox's working directory and environment unless you override them.
 *
 * Send an `Idempotency-Key`: a retry with the same key returns the same exec instead of starting the command twice, and completes a start that was still `starting`.
 *
 * @see Telnyx\Services\AI\Sandboxes\ExecsService::create()
 *
 * @phpstan-type ExecCreateParamsShape = array{
 *   command: list<string>,
 *   env?: array<string,string>|null,
 *   timeout?: int|null,
 *   workdir?: string|null,
 *   idempotencyKey?: string|null,
 * }
 */
final class ExecCreateParams implements BaseModel
{
    /** @use SdkModel<ExecCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Argv to run, e.g. `["python", "train.py"]`: at most 4096 arguments, each at most 131071 bytes in UTF-8, at most 1 MiB in total, with no NUL byte (else `invalid_command`).
     *
     * @var list<string> $command
     */
    #[Required(list: 'string')]
    public array $command;

    /**
     * Extra environment variables on top of the sandbox's environment. Same rules as on create: POSIX names, no `TELNYX_SANDBOX_` prefix, size limits (else `invalid_env`).
     *
     * @var array<string,string>|null $env
     */
    #[Optional(map: 'string')]
    public ?array $env;

    /**
     * Stop the process after this many seconds (status `terminated`, reason `timeout`). Default: no limit. At most 2147483647 (about 68 years); it never outlives the sandbox.
     */
    #[Optional(nullable: true)]
    public ?int $timeout;

    /**
     * Absolute working directory (else `invalid_workdir`). Defaults to the sandbox's working directory.
     */
    #[Optional(nullable: true)]
    public ?string $workdir;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new ExecCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ExecCreateParams::with(command: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ExecCreateParams)->withCommand(...)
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
     * @param list<string> $command
     * @param array<string,string>|null $env
     */
    public static function with(
        array $command,
        int|Omitted|null $timeout = Omitted::VALUE,
        string|Omitted|null $workdir = Omitted::VALUE,
        ?array $env = null,
        ?string $idempotencyKey = null,
    ): self {
        $self = new self;

        $self['command'] = $command;

        null !== $env && $self['env'] = $env;
        Omitted::VALUE !== $timeout && $self['timeout'] = $timeout;
        Omitted::VALUE !== $workdir && $self['workdir'] = $workdir;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * Argv to run, e.g. `["python", "train.py"]`: at most 4096 arguments, each at most 131071 bytes in UTF-8, at most 1 MiB in total, with no NUL byte (else `invalid_command`).
     *
     * @param list<string> $command
     */
    public function withCommand(array $command): self
    {
        $self = clone $this;
        $self['command'] = $command;

        return $self;
    }

    /**
     * Extra environment variables on top of the sandbox's environment. Same rules as on create: POSIX names, no `TELNYX_SANDBOX_` prefix, size limits (else `invalid_env`).
     *
     * @param array<string,string> $env
     */
    public function withEnv(array $env): self
    {
        $self = clone $this;
        $self['env'] = $env;

        return $self;
    }

    /**
     * Stop the process after this many seconds (status `terminated`, reason `timeout`). Default: no limit. At most 2147483647 (about 68 years); it never outlives the sandbox.
     */
    public function withTimeout(?int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * Absolute working directory (else `invalid_workdir`). Defaults to the sandbox's working directory.
     */
    public function withWorkdir(?string $workdir): self
    {
        $self = clone $this;
        $self['workdir'] = $workdir;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
