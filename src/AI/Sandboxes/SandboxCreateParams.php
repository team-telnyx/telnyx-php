<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\AI\Sandboxes\ReadinessProbe\ExecProbe;
use Telnyx\AI\Sandboxes\ReadinessProbe\TcpPortProbe;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Creates a sandbox and returns it at once in state `queued`. It then starts in the background (`queued` → `preparing`, when its GPUs need preparing → `scheduled` → `starting` → `running`); follow it with `GET /ai/sandboxes/{sandbox_id}`, or wait for it to end with `GET /ai/sandboxes/{sandbox_id}/wait`.
 *
 * Set `gpu` to a type and a count from its `allowed_counts`, as listed by `GET /ai/sandbox-gpu-types`: from one GPU up to the type's largest count, which is a whole GPU node. The sandbox's CPU, memory and disk are the type's per-GPU sizes × the count.
 *
 * Defaults: `timeout` 300 s (send `null` for no limit), `queue_timeout` 600 s, network mode `public`.
 *
 * When there's no capacity, the sandbox waits in the queue for up to `queue_timeout`; queued and preparing time isn't billed. A create that would take your organization over its GPU limit for the type fails at once with `quota_exceeded`; contact support to raise the limit.
 *
 * Each identifier in `secrets` names one of your organization's integration secrets and becomes an environment variable named by the identifier in upper case (`hf_token` → `HF_TOKEN`), holding the secret's value when the sandbox starts. Only `bearer` secrets whose identifiers are lowercase letters, digits and `_` (not starting with a digit) can be named; anything else fails at once with `invalid_env` or `unknown_secret`. A secret deleted before the sandbox starts ends it with `secret_not_found`.
 *
 * Send an `Idempotency-Key`: if the response is lost, a retry with the same key returns the same sandbox instead of starting (and billing) a second one.
 *
 * @see Telnyx\Services\AI\SandboxesService::create()
 *
 * @phpstan-import-type ReadinessProbeVariants from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type GPUSpecShape from \Telnyx\AI\Sandboxes\GPUSpec
 * @phpstan-import-type ImageSpecShape from \Telnyx\AI\Sandboxes\ImageSpec
 * @phpstan-import-type ReadinessProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe
 *
 * @phpstan-type SandboxCreateParamsShape = array{
 *   gpu: GPUSpec|GPUSpecShape,
 *   image: ImageSpec|ImageSpecShape,
 *   blockNetwork?: bool|null,
 *   cidrAllowlist?: list<string>|null,
 *   command?: list<string>|null,
 *   env?: array<string,string>|null,
 *   idleTimeout?: int|null,
 *   logBucket?: string|null,
 *   name?: string|null,
 *   queueTimeout?: int|null,
 *   readinessProbe?: ReadinessProbeShape|null,
 *   secrets?: list<string>|null,
 *   tags?: array<string,string>|null,
 *   timeout?: int|null,
 *   workdir?: string|null,
 *   idempotencyKey?: string|null,
 * }
 */
final class SandboxCreateParams implements BaseModel
{
    /** @use SdkModel<SandboxCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The GPU type and a count from its `allowed_counts`, as listed by `GET /ai/sandbox-gpu-types`. The sandbox gets that many GPUs of the type, with the type's per-GPU CPU, memory and disk × the count.
     */
    #[Required]
    public GPUSpec $gpu;

    /**
     * The container image to run. The image must be publicly pullable and have a `linux/amd64` variant.
     */
    #[Required]
    public ImageSpec $image;

    /**
     * No network at all, not even DNS (network mode `blocked`). Can't be combined with `cidr_allowlist`.
     */
    #[Optional('block_network')]
    public ?bool $blockNetwork;

    /**
     * Allow outbound traffic only to these CIDRs (network mode `allowlist`). Internal address ranges are always excluded; a CIDR entirely inside them fails with `cidr_not_allowed`. DNS isn't included: allow your resolver's addresses, or connect by IP. Can't be combined with `block_network`.
     *
     * @var list<string>|null $cidrAllowlist
     */
    #[Optional('cidr_allowlist', list: 'string', nullable: true)]
    public ?array $cidrAllowlist;

    /**
     * Full argv to run, replacing the image's ENTRYPOINT and CMD. Omit it to run the image's own ENTRYPOINT + CMD; if the image has neither, the sandbox ends with `termination_reason: no_command`.
     *
     * @var list<string>|null $command
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $command;

    /**
     * Environment variables, on top of the image's. Names must be POSIX names and can't start with `TELNYX_SANDBOX_`; at most 256 variables, 32 KiB each and 256 KiB in total (else `invalid_env`). A secret wins over a plain variable of the same name.
     *
     * @var array<string,string>|null $env
     */
    #[Optional(map: 'string')]
    public ?array $env;

    /**
     * End the sandbox (reason `idle_timeout`) after this many seconds of no activity. Activity is an exec running, starting or finishing, and stdin written to an exec or to the main process. Reading output doesn't count, nor do file calls (reading, writing, listing or deleting files), nor does the main process's own work: a sandbox whose main process is a server, with nothing else going on, ends after `idle_timeout`. Must not exceed `timeout` when that is a number. Default: none.
     */
    #[Optional('idle_timeout', nullable: true)]
    public ?int $idleTimeout;

    /**
     * Your own Cloud Storage bucket for this sandbox's logs. It must exist, belong to your organization, be in the Cloud Storage region this service keeps sandbox logs in, and be writable; otherwise the create fails with `log_bucket_not_allowed`. Omit it to use a bucket created for you in your account, with a 30-day lifecycle rule; the sandbox waits for that bucket before it waits for capacity.
     */
    #[Optional('log_bucket', nullable: true)]
    public ?string $logBucket;

    /**
     * Optional name, unique among your non-terminated sandboxes (else `name_conflict`); reusable once the sandbox holding it is terminated. Look it up with `GET /ai/sandboxes?name=…`.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * How long to wait before placement, in seconds: resolving the image, waiting for capacity and preparing GPUs all count. Then the sandbox ends with `queue_timeout`, so with `0` it always does. Queued and preparing time isn't billed.
     */
    #[Optional('queue_timeout')]
    public ?int $queueTimeout;

    /**
     * How to tell the sandbox is ready; drives the `ready` field. Set exactly one of `tcp_port` or `exec`; the other may be omitted or `null`.
     *
     * @var ReadinessProbeVariants|null $readinessProbe
     */
    #[Optional('readiness_probe', nullable: true)]
    public TcpPortProbe|ExecProbe|null $readinessProbe;

    /**
     * Identifiers of integration secrets, each given to the sandbox as an environment variable named by the identifier in upper case (`hf_token` → `HF_TOKEN`), holding the secret's value when the sandbox starts. Identifiers must be lowercase letters, digits and `_`, not starting with a digit, at most 253 characters; at most 32 secrets, none twice (else `invalid_env`). Only `bearer` secrets of your organization can be named (else `unknown_secret`). A secret wins over an `env` variable of the same name. Values are never stored or returned. If a secret is deleted before the sandbox starts, the sandbox ends with `secret_not_found`.
     *
     * @var list<string>|null $secrets
     */
    #[Optional(list: 'string')]
    public ?array $secrets;

    /**
     * Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
     *
     * @var array<string,string>|null $tags
     */
    #[Optional(map: 'string')]
    public ?array $tags;

    /**
     * Maximum lifetime in seconds. Omitted: 300 s. `null`: no limit; the sandbox runs until it's terminated. There's no maximum. Send an explicit `null` for no limit: a client that drops null fields gets the 300 s default.
     */
    #[Optional(nullable: true)]
    public ?int $timeout;

    /**
     * Absolute working directory (else `invalid_workdir`). Defaults to the image's WorkingDir, then `/`. Execs default to it too.
     */
    #[Optional(nullable: true)]
    public ?string $workdir;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new SandboxCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SandboxCreateParams::with(gpu: ..., image: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SandboxCreateParams)->withGPU(...)->withImage(...)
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
     * @param GPUSpec|GPUSpecShape $gpu
     * @param ImageSpec|ImageSpecShape $image
     * @param list<string>|Omitted|null $cidrAllowlist
     * @param list<string>|Omitted|null $command
     * @param ReadinessProbeShape|Omitted|null $readinessProbe
     * @param array<string,string>|null $env
     * @param list<string>|null $secrets
     * @param array<string,string>|null $tags
     */
    public static function with(
        GPUSpec|array $gpu,
        ImageSpec|array $image,
        array|Omitted|null $cidrAllowlist = Omitted::VALUE,
        array|Omitted|null $command = Omitted::VALUE,
        int|Omitted|null $idleTimeout = Omitted::VALUE,
        string|Omitted|null $logBucket = Omitted::VALUE,
        string|Omitted|null $name = Omitted::VALUE,
        Omitted|TcpPortProbe|array|ExecProbe|null $readinessProbe = Omitted::VALUE,
        int|Omitted|null $timeout = Omitted::VALUE,
        string|Omitted|null $workdir = Omitted::VALUE,
        ?bool $blockNetwork = null,
        ?array $env = null,
        ?int $queueTimeout = null,
        ?array $secrets = null,
        ?array $tags = null,
        ?string $idempotencyKey = null,
    ): self {
        $self = new self;

        $self['gpu'] = $gpu;
        $self['image'] = $image;

        null !== $blockNetwork && $self['blockNetwork'] = $blockNetwork;
        Omitted::VALUE !== $cidrAllowlist && $self['cidrAllowlist'] = $cidrAllowlist;
        Omitted::VALUE !== $command && $self['command'] = $command;
        null !== $env && $self['env'] = $env;
        Omitted::VALUE !== $idleTimeout && $self['idleTimeout'] = $idleTimeout;
        Omitted::VALUE !== $logBucket && $self['logBucket'] = $logBucket;
        Omitted::VALUE !== $name && $self['name'] = $name;
        null !== $queueTimeout && $self['queueTimeout'] = $queueTimeout;
        Omitted::VALUE !== $readinessProbe && $self['readinessProbe'] = $readinessProbe;
        null !== $secrets && $self['secrets'] = $secrets;
        null !== $tags && $self['tags'] = $tags;
        Omitted::VALUE !== $timeout && $self['timeout'] = $timeout;
        Omitted::VALUE !== $workdir && $self['workdir'] = $workdir;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * The GPU type and a count from its `allowed_counts`, as listed by `GET /ai/sandbox-gpu-types`. The sandbox gets that many GPUs of the type, with the type's per-GPU CPU, memory and disk × the count.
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
     * No network at all, not even DNS (network mode `blocked`). Can't be combined with `cidr_allowlist`.
     */
    public function withBlockNetwork(bool $blockNetwork): self
    {
        $self = clone $this;
        $self['blockNetwork'] = $blockNetwork;

        return $self;
    }

    /**
     * Allow outbound traffic only to these CIDRs (network mode `allowlist`). Internal address ranges are always excluded; a CIDR entirely inside them fails with `cidr_not_allowed`. DNS isn't included: allow your resolver's addresses, or connect by IP. Can't be combined with `block_network`.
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
     * Full argv to run, replacing the image's ENTRYPOINT and CMD. Omit it to run the image's own ENTRYPOINT + CMD; if the image has neither, the sandbox ends with `termination_reason: no_command`.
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
     * Environment variables, on top of the image's. Names must be POSIX names and can't start with `TELNYX_SANDBOX_`; at most 256 variables, 32 KiB each and 256 KiB in total (else `invalid_env`). A secret wins over a plain variable of the same name.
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
     * End the sandbox (reason `idle_timeout`) after this many seconds of no activity. Activity is an exec running, starting or finishing, and stdin written to an exec or to the main process. Reading output doesn't count, nor do file calls (reading, writing, listing or deleting files), nor does the main process's own work: a sandbox whose main process is a server, with nothing else going on, ends after `idle_timeout`. Must not exceed `timeout` when that is a number. Default: none.
     */
    public function withIdleTimeout(?int $idleTimeout): self
    {
        $self = clone $this;
        $self['idleTimeout'] = $idleTimeout;

        return $self;
    }

    /**
     * Your own Cloud Storage bucket for this sandbox's logs. It must exist, belong to your organization, be in the Cloud Storage region this service keeps sandbox logs in, and be writable; otherwise the create fails with `log_bucket_not_allowed`. Omit it to use a bucket created for you in your account, with a 30-day lifecycle rule; the sandbox waits for that bucket before it waits for capacity.
     */
    public function withLogBucket(?string $logBucket): self
    {
        $self = clone $this;
        $self['logBucket'] = $logBucket;

        return $self;
    }

    /**
     * Optional name, unique among your non-terminated sandboxes (else `name_conflict`); reusable once the sandbox holding it is terminated. Look it up with `GET /ai/sandboxes?name=…`.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * How long to wait before placement, in seconds: resolving the image, waiting for capacity and preparing GPUs all count. Then the sandbox ends with `queue_timeout`, so with `0` it always does. Queued and preparing time isn't billed.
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
     * Identifiers of integration secrets, each given to the sandbox as an environment variable named by the identifier in upper case (`hf_token` → `HF_TOKEN`), holding the secret's value when the sandbox starts. Identifiers must be lowercase letters, digits and `_`, not starting with a digit, at most 253 characters; at most 32 secrets, none twice (else `invalid_env`). Only `bearer` secrets of your organization can be named (else `unknown_secret`). A secret wins over an `env` variable of the same name. Values are never stored or returned. If a secret is deleted before the sandbox starts, the sandbox ends with `secret_not_found`.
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
     * Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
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
     * Maximum lifetime in seconds. Omitted: 300 s. `null`: no limit; the sandbox runs until it's terminated. There's no maximum. Send an explicit `null` for no limit: a client that drops null fields gets the 300 s default.
     */
    public function withTimeout(?int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * Absolute working directory (else `invalid_workdir`). Defaults to the image's WorkingDir, then `/`. Execs default to it too.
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
