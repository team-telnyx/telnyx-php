<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\AI\Sandboxes\ReadinessProbe\ExecProbe;
use Telnyx\AI\Sandboxes\ReadinessProbe\TcpPortProbe;
use Telnyx\AI\Sandboxes\Sandbox\LogsIncompleteReason;
use Telnyx\AI\Sandboxes\Sandbox\NetworkMode;
use Telnyx\AI\Sandboxes\Sandbox\Resolved;
use Telnyx\AI\Sandboxes\Sandbox\TerminationReason;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A sandbox: one container image running in its own virtual machine. Terminated sandboxes stay readable for at least 30 days.
 *
 * @phpstan-import-type ReadinessProbeVariants from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type GPUSpecShape from \Telnyx\AI\Sandboxes\GPUSpec
 * @phpstan-import-type ImageSpecShape from \Telnyx\AI\Sandboxes\ImageSpec
 * @phpstan-import-type ReadinessProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type ResolvedShape from \Telnyx\AI\Sandboxes\Sandbox\Resolved
 *
 * @phpstan-type SandboxShape = array{
 *   id: string,
 *   cidrAllowlist: list<string>|null,
 *   command: list<string>|null,
 *   cpu: float,
 *   createdAt: \DateTimeInterface,
 *   diskGib: int,
 *   env: array<string,string>,
 *   exitCode: int|null,
 *   gpu: GPUSpec|GPUSpecShape,
 *   idleTimeout: int|null,
 *   image: ImageSpec|ImageSpecShape,
 *   logBucket: string|null,
 *   logsIncomplete: bool,
 *   logsIncompleteReason: null|LogsIncompleteReason|value-of<LogsIncompleteReason>,
 *   memoryMib: int,
 *   name: string|null,
 *   networkMode: NetworkMode|value-of<NetworkMode>,
 *   queueTimeout: int,
 *   readinessProbe: ReadinessProbeShape|null,
 *   ready: bool,
 *   resolved: null|Resolved|ResolvedShape,
 *   secrets: list<string>,
 *   startedAt: \DateTimeInterface|null,
 *   state: SandboxState|value-of<SandboxState>,
 *   tags: array<string,string>,
 *   terminatedAt: \DateTimeInterface|null,
 *   terminationMessage: string|null,
 *   terminationReason: null|TerminationReason|value-of<TerminationReason>,
 *   timeout: int|null,
 *   workdir: string|null,
 * }
 */
final class Sandbox implements BaseModel
{
    /** @use SdkModel<SandboxShape> */
    use SdkModel;

    /**
     * Sandbox ID (`sb-…`).
     */
    #[Required]
    public string $id;

    /**
     * Allowed CIDRs, if any.
     *
     * @var list<string>|null $cidrAllowlist
     */
    #[Required('cidr_allowlist', list: 'string')]
    public ?array $cidrAllowlist;

    /**
     * As requested.
     *
     * @var list<string>|null $command
     */
    #[Required(list: 'string')]
    public ?array $command;

    /**
     * CPU cores: the GPU type's per-GPU default × the GPU count.
     */
    #[Required]
    public float $cpu;

    /**
     * When it was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Size in GiB of `/data`, the sandbox's own disk: the GPU type's per-GPU default × the GPU count. Writing past it fails with "no space left on device", and the sandbox keeps running. Everything written outside `/data` counts against the root filesystem's separate limit (`root_disk_gib` in the GPU types list); going past that ends the sandbox with `disk_limit_exceeded`.
     */
    #[Required('disk_gib')]
    public int $diskGib;

    /**
     * As requested.
     *
     * @var array<string,string> $env
     */
    #[Required(map: 'string')]
    public array $env;

    /**
     * The main process's exit code; set whenever it ran.
     */
    #[Required('exit_code')]
    public ?int $exitCode;

    /**
     * The rented GPU type and count.
     */
    #[Required]
    public GPUSpec $gpu;

    /**
     * Idle timeout in seconds, if set.
     */
    #[Required('idle_timeout')]
    public ?int $idleTimeout;

    /**
     * The container image to run. The image must be publicly pullable and have a `linux/amd64` variant.
     */
    #[Required]
    public ImageSpec $image;

    /**
     * The bucket the sandbox's logs go to, the bucket created for you included; `null` until it's known.
     */
    #[Required('log_bucket')]
    public ?string $logBucket;

    /**
     * Some output is permanently missing from the archive.
     */
    #[Required('logs_incomplete')]
    public bool $logsIncomplete;

    /**
     * Why some of the sandbox's output is permanently missing from the archive:
     * `log_bucket_unavailable` (the log bucket couldn't be written), `node_lost` (the
     * sandbox's node was lost), `logs_missing` (output was lost on its way to the
     * archive), `logs_unverified` (the sandbox's output couldn't be counted, so the
     * archive can't be shown complete), or `size_cap_reached` (the output passed the
     * size cap).
     *
     * @var value-of<LogsIncompleteReason>|null $logsIncompleteReason
     */
    #[Required('logs_incomplete_reason', enum: LogsIncompleteReason::class)]
    public ?string $logsIncompleteReason;

    /**
     * Memory in MiB: the GPU type's per-GPU default × the GPU count.
     */
    #[Required('memory_mib')]
    public int $memoryMib;

    /**
     * Name, if one was given.
     */
    #[Required]
    public ?string $name;

    /**
     * Fixed at create.
     *
     * @var value-of<NetworkMode> $networkMode
     */
    #[Required('network_mode', enum: NetworkMode::class)]
    public string $networkMode;

    /**
     * Queue timeout in seconds.
     */
    #[Required('queue_timeout')]
    public int $queueTimeout;

    /**
     * How to tell the sandbox is ready; drives the `ready` field. Set exactly one of `tcp_port` or `exec`; the other may be omitted or `null`.
     *
     * @var ReadinessProbeVariants|null $readinessProbe
     */
    #[Required('readiness_probe')]
    public TcpPortProbe|ExecProbe|null $readinessProbe;

    /**
     * Whether the readiness probe passes. Without a probe, `true` once `running`.
     */
    #[Required]
    public bool $ready;

    /**
     * What actually runs, resolved before the sandbox is placed. Set once the image
     * is resolved.
     */
    #[Required]
    public ?Resolved $resolved;

    /**
     * The identifiers of the integration secrets given to the sandbox as environment variables. Values are never shown.
     *
     * @var list<string> $secrets
     */
    #[Required(list: 'string')]
    public array $secrets;

    /**
     * When it entered `running`.
     */
    #[Required('started_at')]
    public ?\DateTimeInterface $startedAt;

    /**
     * Lifecycle state: `queued` → `preparing` (GPU preparation, when needed) →
     * `scheduled` → `starting` (pulling the image) → `running` → `terminated`.
     * Any non-terminal state can go straight to `terminated`, which is final.
     *
     * @var value-of<SandboxState> $state
     */
    #[Required(enum: SandboxState::class)]
    public string $state;

    /**
     * Your tags.
     *
     * @var array<string,string> $tags
     */
    #[Required(map: 'string')]
    public array $tags;

    /**
     * When it entered `terminated`.
     */
    #[Required('terminated_at')]
    public ?\DateTimeInterface $terminatedAt;

    /**
     * Why the sandbox ended, when there's more to say than `termination_reason`. Set in three cases only. With `image_pull_failed`, before the sandbox ran: the registry's own message, or what Telnyx's checks of the image found (the reference, the image's platform, ENTRYPOINT/CMD, WorkingDir or User). Text from your registry is shown as received, cleaned of control characters. With `internal_error`: a short reason from Telnyx, such as the sandbox's disk not being ready. With `secret_not_found`: which secret couldn't be read, and why.
     */
    #[Required('termination_message')]
    public ?string $terminationMessage;

    /**
     * Why the sandbox ended. Always set once `state` is `terminated`.
     *
     * - Before running: `queue_timeout`, `terminated_by_user` (cancelled while queued), `image_pull_failed` (the image can't be used; `termination_message` says why when it's known), `no_command` (the image has no ENTRYPOINT or CMD and no `command` was given), `secret_not_found` (a secret named in `secrets` couldn't be read when the sandbox started; `termination_message` says which), `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `internal_error`.
     * - From running: `exit` (see `exit_code`), `timeout`, `idle_timeout`, `terminated_by_user`, `oom_killed`, `disk_limit_exceeded`, `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `node_lost`, `internal_error`.
     *
     * `spend_limit_reached`: your account, or the API key that created the sandbox, reached its Sandboxes spend limit. A sandbox ended this way isn't restarted when the limit is raised.
     *
     * @var value-of<TerminationReason>|null $terminationReason
     */
    #[Required('termination_reason', enum: TerminationReason::class)]
    public ?string $terminationReason;

    /**
     * Maximum lifetime in seconds; `null` means no limit.
     */
    #[Required]
    public ?int $timeout;

    /**
     * As requested.
     */
    #[Required]
    public ?string $workdir;

    /**
     * `new Sandbox()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Sandbox::with(
     *   id: ...,
     *   cidrAllowlist: ...,
     *   command: ...,
     *   cpu: ...,
     *   createdAt: ...,
     *   diskGib: ...,
     *   env: ...,
     *   exitCode: ...,
     *   gpu: ...,
     *   idleTimeout: ...,
     *   image: ...,
     *   logBucket: ...,
     *   logsIncomplete: ...,
     *   logsIncompleteReason: ...,
     *   memoryMib: ...,
     *   name: ...,
     *   networkMode: ...,
     *   queueTimeout: ...,
     *   readinessProbe: ...,
     *   ready: ...,
     *   resolved: ...,
     *   secrets: ...,
     *   startedAt: ...,
     *   state: ...,
     *   tags: ...,
     *   terminatedAt: ...,
     *   terminationMessage: ...,
     *   terminationReason: ...,
     *   timeout: ...,
     *   workdir: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Sandbox)
     *   ->withID(...)
     *   ->withCidrAllowlist(...)
     *   ->withCommand(...)
     *   ->withCPU(...)
     *   ->withCreatedAt(...)
     *   ->withDiskGib(...)
     *   ->withEnv(...)
     *   ->withExitCode(...)
     *   ->withGPU(...)
     *   ->withIdleTimeout(...)
     *   ->withImage(...)
     *   ->withLogBucket(...)
     *   ->withLogsIncomplete(...)
     *   ->withLogsIncompleteReason(...)
     *   ->withMemoryMib(...)
     *   ->withName(...)
     *   ->withNetworkMode(...)
     *   ->withQueueTimeout(...)
     *   ->withReadinessProbe(...)
     *   ->withReady(...)
     *   ->withResolved(...)
     *   ->withSecrets(...)
     *   ->withStartedAt(...)
     *   ->withState(...)
     *   ->withTags(...)
     *   ->withTerminatedAt(...)
     *   ->withTerminationMessage(...)
     *   ->withTerminationReason(...)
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
     * @param list<string>|null $cidrAllowlist
     * @param list<string>|null $command
     * @param array<string,string> $env
     * @param GPUSpec|GPUSpecShape $gpu
     * @param ImageSpec|ImageSpecShape $image
     * @param LogsIncompleteReason|value-of<LogsIncompleteReason>|null $logsIncompleteReason
     * @param NetworkMode|value-of<NetworkMode> $networkMode
     * @param ReadinessProbeShape|null $readinessProbe
     * @param Resolved|ResolvedShape|null $resolved
     * @param list<string> $secrets
     * @param SandboxState|value-of<SandboxState> $state
     * @param array<string,string> $tags
     * @param TerminationReason|value-of<TerminationReason>|null $terminationReason
     */
    public static function with(
        string $id,
        ?array $cidrAllowlist,
        ?array $command,
        float $cpu,
        \DateTimeInterface $createdAt,
        int $diskGib,
        array $env,
        ?int $exitCode,
        GPUSpec|array $gpu,
        ?int $idleTimeout,
        ImageSpec|array $image,
        ?string $logBucket,
        bool $logsIncomplete,
        LogsIncompleteReason|string|null $logsIncompleteReason,
        int $memoryMib,
        ?string $name,
        NetworkMode|string $networkMode,
        int $queueTimeout,
        TcpPortProbe|array|ExecProbe|null $readinessProbe,
        bool $ready,
        Resolved|array|null $resolved,
        array $secrets,
        ?\DateTimeInterface $startedAt,
        SandboxState|string $state,
        array $tags,
        ?\DateTimeInterface $terminatedAt,
        ?string $terminationMessage,
        TerminationReason|string|null $terminationReason,
        ?int $timeout,
        ?string $workdir,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['cidrAllowlist'] = $cidrAllowlist;
        $self['command'] = $command;
        $self['cpu'] = $cpu;
        $self['createdAt'] = $createdAt;
        $self['diskGib'] = $diskGib;
        $self['env'] = $env;
        $self['exitCode'] = $exitCode;
        $self['gpu'] = $gpu;
        $self['idleTimeout'] = $idleTimeout;
        $self['image'] = $image;
        $self['logBucket'] = $logBucket;
        $self['logsIncomplete'] = $logsIncomplete;
        $self['logsIncompleteReason'] = $logsIncompleteReason;
        $self['memoryMib'] = $memoryMib;
        $self['name'] = $name;
        $self['networkMode'] = $networkMode;
        $self['queueTimeout'] = $queueTimeout;
        $self['readinessProbe'] = $readinessProbe;
        $self['ready'] = $ready;
        $self['resolved'] = $resolved;
        $self['secrets'] = $secrets;
        $self['startedAt'] = $startedAt;
        $self['state'] = $state;
        $self['tags'] = $tags;
        $self['terminatedAt'] = $terminatedAt;
        $self['terminationMessage'] = $terminationMessage;
        $self['terminationReason'] = $terminationReason;
        $self['timeout'] = $timeout;
        $self['workdir'] = $workdir;

        return $self;
    }

    /**
     * Sandbox ID (`sb-…`).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Allowed CIDRs, if any.
     *
     * @param list<string>|null $cidrAllowlist
     */
    public function withCidrAllowlist(?array $cidrAllowlist): self
    {
        $self = clone $this;
        $self['cidrAllowlist'] = $cidrAllowlist;

        return $self;
    }

    /**
     * As requested.
     *
     * @param list<string>|null $command
     */
    public function withCommand(?array $command): self
    {
        $self = clone $this;
        $self['command'] = $command;

        return $self;
    }

    /**
     * CPU cores: the GPU type's per-GPU default × the GPU count.
     */
    public function withCPU(float $cpu): self
    {
        $self = clone $this;
        $self['cpu'] = $cpu;

        return $self;
    }

    /**
     * When it was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Size in GiB of `/data`, the sandbox's own disk: the GPU type's per-GPU default × the GPU count. Writing past it fails with "no space left on device", and the sandbox keeps running. Everything written outside `/data` counts against the root filesystem's separate limit (`root_disk_gib` in the GPU types list); going past that ends the sandbox with `disk_limit_exceeded`.
     */
    public function withDiskGib(int $diskGib): self
    {
        $self = clone $this;
        $self['diskGib'] = $diskGib;

        return $self;
    }

    /**
     * As requested.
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
     * The main process's exit code; set whenever it ran.
     */
    public function withExitCode(?int $exitCode): self
    {
        $self = clone $this;
        $self['exitCode'] = $exitCode;

        return $self;
    }

    /**
     * The rented GPU type and count.
     *
     * @param GPUSpec|GPUSpecShape $gpu
     */
    public function withGPU(GPUSpec|array $gpu): self
    {
        $self = clone $this;
        $self['gpu'] = $gpu;

        return $self;
    }

    /**
     * Idle timeout in seconds, if set.
     */
    public function withIdleTimeout(?int $idleTimeout): self
    {
        $self = clone $this;
        $self['idleTimeout'] = $idleTimeout;

        return $self;
    }

    /**
     * The container image to run. The image must be publicly pullable and have a `linux/amd64` variant.
     *
     * @param ImageSpec|ImageSpecShape $image
     */
    public function withImage(ImageSpec|array $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * The bucket the sandbox's logs go to, the bucket created for you included; `null` until it's known.
     */
    public function withLogBucket(?string $logBucket): self
    {
        $self = clone $this;
        $self['logBucket'] = $logBucket;

        return $self;
    }

    /**
     * Some output is permanently missing from the archive.
     */
    public function withLogsIncomplete(bool $logsIncomplete): self
    {
        $self = clone $this;
        $self['logsIncomplete'] = $logsIncomplete;

        return $self;
    }

    /**
     * Why some of the sandbox's output is permanently missing from the archive:
     * `log_bucket_unavailable` (the log bucket couldn't be written), `node_lost` (the
     * sandbox's node was lost), `logs_missing` (output was lost on its way to the
     * archive), `logs_unverified` (the sandbox's output couldn't be counted, so the
     * archive can't be shown complete), or `size_cap_reached` (the output passed the
     * size cap).
     *
     * @param LogsIncompleteReason|value-of<LogsIncompleteReason>|null $logsIncompleteReason
     */
    public function withLogsIncompleteReason(
        LogsIncompleteReason|string|null $logsIncompleteReason
    ): self {
        $self = clone $this;
        $self['logsIncompleteReason'] = $logsIncompleteReason;

        return $self;
    }

    /**
     * Memory in MiB: the GPU type's per-GPU default × the GPU count.
     */
    public function withMemoryMib(int $memoryMib): self
    {
        $self = clone $this;
        $self['memoryMib'] = $memoryMib;

        return $self;
    }

    /**
     * Name, if one was given.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Fixed at create.
     *
     * @param NetworkMode|value-of<NetworkMode> $networkMode
     */
    public function withNetworkMode(NetworkMode|string $networkMode): self
    {
        $self = clone $this;
        $self['networkMode'] = $networkMode;

        return $self;
    }

    /**
     * Queue timeout in seconds.
     */
    public function withQueueTimeout(int $queueTimeout): self
    {
        $self = clone $this;
        $self['queueTimeout'] = $queueTimeout;

        return $self;
    }

    /**
     * How to tell the sandbox is ready; drives the `ready` field. Set exactly one of `tcp_port` or `exec`; the other may be omitted or `null`.
     *
     * @param ReadinessProbeShape|null $readinessProbe
     */
    public function withReadinessProbe(
        TcpPortProbe|array|ExecProbe|null $readinessProbe
    ): self {
        $self = clone $this;
        $self['readinessProbe'] = $readinessProbe;

        return $self;
    }

    /**
     * Whether the readiness probe passes. Without a probe, `true` once `running`.
     */
    public function withReady(bool $ready): self
    {
        $self = clone $this;
        $self['ready'] = $ready;

        return $self;
    }

    /**
     * What actually runs, resolved before the sandbox is placed. Set once the image
     * is resolved.
     *
     * @param Resolved|ResolvedShape|null $resolved
     */
    public function withResolved(Resolved|array|null $resolved): self
    {
        $self = clone $this;
        $self['resolved'] = $resolved;

        return $self;
    }

    /**
     * The identifiers of the integration secrets given to the sandbox as environment variables. Values are never shown.
     *
     * @param list<string> $secrets
     */
    public function withSecrets(array $secrets): self
    {
        $self = clone $this;
        $self['secrets'] = $secrets;

        return $self;
    }

    /**
     * When it entered `running`.
     */
    public function withStartedAt(?\DateTimeInterface $startedAt): self
    {
        $self = clone $this;
        $self['startedAt'] = $startedAt;

        return $self;
    }

    /**
     * Lifecycle state: `queued` → `preparing` (GPU preparation, when needed) →
     * `scheduled` → `starting` (pulling the image) → `running` → `terminated`.
     * Any non-terminal state can go straight to `terminated`, which is final.
     *
     * @param SandboxState|value-of<SandboxState> $state
     */
    public function withState(SandboxState|string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }

    /**
     * Your tags.
     *
     * @param array<string,string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * When it entered `terminated`.
     */
    public function withTerminatedAt(?\DateTimeInterface $terminatedAt): self
    {
        $self = clone $this;
        $self['terminatedAt'] = $terminatedAt;

        return $self;
    }

    /**
     * Why the sandbox ended, when there's more to say than `termination_reason`. Set in three cases only. With `image_pull_failed`, before the sandbox ran: the registry's own message, or what Telnyx's checks of the image found (the reference, the image's platform, ENTRYPOINT/CMD, WorkingDir or User). Text from your registry is shown as received, cleaned of control characters. With `internal_error`: a short reason from Telnyx, such as the sandbox's disk not being ready. With `secret_not_found`: which secret couldn't be read, and why.
     */
    public function withTerminationMessage(?string $terminationMessage): self
    {
        $self = clone $this;
        $self['terminationMessage'] = $terminationMessage;

        return $self;
    }

    /**
     * Why the sandbox ended. Always set once `state` is `terminated`.
     *
     * - Before running: `queue_timeout`, `terminated_by_user` (cancelled while queued), `image_pull_failed` (the image can't be used; `termination_message` says why when it's known), `no_command` (the image has no ENTRYPOINT or CMD and no `command` was given), `secret_not_found` (a secret named in `secrets` couldn't be read when the sandbox started; `termination_message` says which), `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `internal_error`.
     * - From running: `exit` (see `exit_code`), `timeout`, `idle_timeout`, `terminated_by_user`, `oom_killed`, `disk_limit_exceeded`, `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `node_lost`, `internal_error`.
     *
     * `spend_limit_reached`: your account, or the API key that created the sandbox, reached its Sandboxes spend limit. A sandbox ended this way isn't restarted when the limit is raised.
     *
     * @param TerminationReason|value-of<TerminationReason>|null $terminationReason
     */
    public function withTerminationReason(
        TerminationReason|string|null $terminationReason
    ): self {
        $self = clone $this;
        $self['terminationReason'] = $terminationReason;

        return $self;
    }

    /**
     * Maximum lifetime in seconds; `null` means no limit.
     */
    public function withTimeout(?int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * As requested.
     */
    public function withWorkdir(?string $workdir): self
    {
        $self = clone $this;
        $self['workdir'] = $workdir;

        return $self;
    }
}
