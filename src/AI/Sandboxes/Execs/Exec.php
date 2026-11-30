<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\Exec\Reason;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A process started in a sandbox. It keeps running when clients disconnect. Execs live as long as their sandbox.
 *
 * @phpstan-type ExecShape = array{
 *   id: string,
 *   command: list<string>,
 *   createdAt: \DateTimeInterface,
 *   env: array<string,string>,
 *   exitCode: int|null,
 *   finishedAt: \DateTimeInterface|null,
 *   reason: null|Reason|value-of<Reason>,
 *   sandboxID: string,
 *   status: ExecStatus|value-of<ExecStatus>,
 *   timeout: int|null,
 *   workdir: string|null,
 * }
 */
final class Exec implements BaseModel
{
    /** @use SdkModel<ExecShape> */
    use SdkModel;

    /**
     * Exec ID (`exec-…`).
     */
    #[Required]
    public string $id;

    /**
     * Argv.
     *
     * @var list<string> $command
     */
    #[Required(list: 'string')]
    public array $command;

    /**
     * When it was started.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The extra environment variables given.
     *
     * @var array<string,string> $env
     */
    #[Required(map: 'string')]
    public array $env;

    /**
     * Set once `exited`. A process killed by a signal reports 128 + the signal number (e.g. 137 for SIGKILL).
     */
    #[Required('exit_code')]
    public ?int $exitCode;

    /**
     * When it ended.
     */
    #[Required('finished_at')]
    public ?\DateTimeInterface $finishedAt;

    /**
     * Why an exec is `failed` or `terminated`:
     * - `sandbox_terminated`: the sandbox ended (or was ending) first;
     * - `timeout`: the exec's `timeout` was reached;
     * - `agent_unavailable`: the sandbox didn't confirm the start in time;
     * - `cancelled`: killed with `SIGKILL` before its start was confirmed. If the start had in fact reached the sandbox, the exec moves on to what really ran, then exits from the kill;
     * - `agent_error`: the sandbox returned an inconsistent answer.
     *
     * @var value-of<Reason>|null $reason
     */
    #[Required(enum: Reason::class)]
    public ?string $reason;

    /**
     * The sandbox it runs in.
     */
    #[Required('sandbox_id')]
    public string $sandboxID;

    /**
     * `starting` → `running` → `exited`. `failed`: the process was never confirmed started (see `reason`: `sandbox_terminated`, `agent_unavailable`, `cancelled` or `agent_error`). An `agent_unavailable` or `cancelled` exec can still move on to `running`, `exited` or `terminated` if its start did reach the sandbox. `terminated`: the process was stopped because the sandbox ended or the exec's `timeout` was reached.
     *
     * @var value-of<ExecStatus> $status
     */
    #[Required(enum: ExecStatus::class)]
    public string $status;

    /**
     * Exec timeout in seconds, if set.
     */
    #[Required]
    public ?int $timeout;

    /**
     * Working directory: the one given, else the sandbox's. `null` when neither is known: the sandbox was created without `workdir` and its image's wasn't read.
     */
    #[Required]
    public ?string $workdir;

    /**
     * `new Exec()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Exec::with(
     *   id: ...,
     *   command: ...,
     *   createdAt: ...,
     *   env: ...,
     *   exitCode: ...,
     *   finishedAt: ...,
     *   reason: ...,
     *   sandboxID: ...,
     *   status: ...,
     *   timeout: ...,
     *   workdir: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Exec)
     *   ->withID(...)
     *   ->withCommand(...)
     *   ->withCreatedAt(...)
     *   ->withEnv(...)
     *   ->withExitCode(...)
     *   ->withFinishedAt(...)
     *   ->withReason(...)
     *   ->withSandboxID(...)
     *   ->withStatus(...)
     *   ->withTimeout(...)
     *   ->withWorkdir(...)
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
     * @param array<string,string> $env
     * @param Reason|value-of<Reason>|null $reason
     * @param ExecStatus|value-of<ExecStatus> $status
     */
    public static function with(
        string $id,
        array $command,
        \DateTimeInterface $createdAt,
        array $env,
        ?int $exitCode,
        ?\DateTimeInterface $finishedAt,
        Reason|string|null $reason,
        string $sandboxID,
        ExecStatus|string $status,
        ?int $timeout,
        ?string $workdir,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['command'] = $command;
        $self['createdAt'] = $createdAt;
        $self['env'] = $env;
        $self['exitCode'] = $exitCode;
        $self['finishedAt'] = $finishedAt;
        $self['reason'] = $reason;
        $self['sandboxID'] = $sandboxID;
        $self['status'] = $status;
        $self['timeout'] = $timeout;
        $self['workdir'] = $workdir;

        return $self;
    }

    /**
     * Exec ID (`exec-…`).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Argv.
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
     * When it was started.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The extra environment variables given.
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
     * Set once `exited`. A process killed by a signal reports 128 + the signal number (e.g. 137 for SIGKILL).
     */
    public function withExitCode(?int $exitCode): self
    {
        $self = clone $this;
        $self['exitCode'] = $exitCode;

        return $self;
    }

    /**
     * When it ended.
     */
    public function withFinishedAt(?\DateTimeInterface $finishedAt): self
    {
        $self = clone $this;
        $self['finishedAt'] = $finishedAt;

        return $self;
    }

    /**
     * Why an exec is `failed` or `terminated`:
     * - `sandbox_terminated`: the sandbox ended (or was ending) first;
     * - `timeout`: the exec's `timeout` was reached;
     * - `agent_unavailable`: the sandbox didn't confirm the start in time;
     * - `cancelled`: killed with `SIGKILL` before its start was confirmed. If the start had in fact reached the sandbox, the exec moves on to what really ran, then exits from the kill;
     * - `agent_error`: the sandbox returned an inconsistent answer.
     *
     * @param Reason|value-of<Reason>|null $reason
     */
    public function withReason(Reason|string|null $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * The sandbox it runs in.
     */
    public function withSandboxID(string $sandboxID): self
    {
        $self = clone $this;
        $self['sandboxID'] = $sandboxID;

        return $self;
    }

    /**
     * `starting` → `running` → `exited`. `failed`: the process was never confirmed started (see `reason`: `sandbox_terminated`, `agent_unavailable`, `cancelled` or `agent_error`). An `agent_unavailable` or `cancelled` exec can still move on to `running`, `exited` or `terminated` if its start did reach the sandbox. `terminated`: the process was stopped because the sandbox ended or the exec's `timeout` was reached.
     *
     * @param ExecStatus|value-of<ExecStatus> $status
     */
    public function withStatus(ExecStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Exec timeout in seconds, if set.
     */
    public function withTimeout(?int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * Working directory: the one given, else the sandbox's. `null` when neither is known: the sandbox was created without `workdir` and its image's wasn't read.
     */
    public function withWorkdir(?string $workdir): self
    {
        $self = clone $this;
        $self['workdir'] = $workdir;

        return $self;
    }
}
