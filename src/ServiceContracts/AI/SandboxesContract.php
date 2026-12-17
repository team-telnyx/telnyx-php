<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI;

use Telnyx\AI\Sandboxes\GPUSpec;
use Telnyx\AI\Sandboxes\ImageSpec;
use Telnyx\AI\Sandboxes\LogStream;
use Telnyx\AI\Sandboxes\ReadinessProbe\ExecProbe;
use Telnyx\AI\Sandboxes\ReadinessProbe\TcpPortProbe;
use Telnyx\AI\Sandboxes\Sandbox;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse;
use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse;
use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\AI\Sandboxes\SandboxState;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type GPUSpecShape from \Telnyx\AI\Sandboxes\GPUSpec
 * @phpstan-import-type ImageSpecShape from \Telnyx\AI\Sandboxes\ImageSpec
 * @phpstan-import-type ReadinessProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SandboxesContract
{
    /**
     * @api
     *
     * @param GPUSpec|GPUSpecShape $gpu Body param: The GPU type and a count from its `allowed_counts`, as listed by `GET /ai/sandbox-gpu-types`. The sandbox gets that many GPUs of the type, with the type's per-GPU CPU, memory and disk × the count.
     * @param ImageSpec|ImageSpecShape $image Body param: The container image to run. The image must be publicly pullable and have a `linux/amd64` variant.
     * @param bool $blockNetwork Body param: No network at all, not even DNS (network mode `blocked`). Can't be combined with `cidr_allowlist`.
     * @param list<string>|Omitted|null $cidrAllowlist Body param: Allow outbound traffic only to these CIDRs (network mode `allowlist`). Internal address ranges are always excluded; a CIDR entirely inside them fails with `cidr_not_allowed`. DNS isn't included: allow your resolver's addresses, or connect by IP. Can't be combined with `block_network`.
     * @param list<string>|Omitted|null $command Body param: Full argv to run, replacing the image's ENTRYPOINT and CMD. Omit it to run the image's own ENTRYPOINT + CMD; if the image has neither, the sandbox ends with `termination_reason: no_command`.
     * @param array<string,string> $env Body param: Environment variables, on top of the image's. Names must be POSIX names and can't start with `TELNYX_SANDBOX_`; at most 256 variables, 32 KiB each and 256 KiB in total (else `invalid_env`). A secret wins over a plain variable of the same name.
     * @param int|Omitted|null $idleTimeout Body param: End the sandbox (reason `idle_timeout`) after this many seconds of no activity. Activity is an exec running, starting or finishing, and stdin written to an exec or to the main process. Reading output doesn't count, nor do file calls (reading, writing, listing or deleting files), nor does the main process's own work: a sandbox whose main process is a server, with nothing else going on, ends after `idle_timeout`. Must not exceed `timeout` when that is a number. Default: none.
     * @param string|Omitted|null $logBucket Body param: Your own Cloud Storage bucket for this sandbox's logs. It must exist, belong to your organization, be in the Cloud Storage region this service keeps sandbox logs in, and be writable; otherwise the create fails with `log_bucket_not_allowed`. Omit it to use a bucket created for you in your account, with a 30-day lifecycle rule; the sandbox waits for that bucket before it waits for capacity.
     * @param string|Omitted|null $name Body param: Optional name, unique among your non-terminated sandboxes (else `name_conflict`); reusable once the sandbox holding it is terminated. Look it up with `GET /ai/sandboxes?name=…`.
     * @param int $queueTimeout Body param: How long to wait before placement, in seconds: resolving the image, waiting for capacity and preparing GPUs all count. Then the sandbox ends with `queue_timeout`, so with `0` it always does. Queued and preparing time isn't billed.
     * @param ReadinessProbeShape|Omitted|null $readinessProbe Body param: How to tell the sandbox is ready; drives the `ready` field. Set exactly one of `tcp_port` or `exec`; the other may be omitted or `null`.
     * @param list<string> $secrets Body param: Identifiers of integration secrets, each given to the sandbox as an environment variable named by the identifier in upper case (`hf_token` → `HF_TOKEN`), holding the secret's value when the sandbox starts. Identifiers must be lowercase letters, digits and `_`, not starting with a digit, at most 253 characters; at most 32 secrets, none twice (else `invalid_env`). Only `bearer` secrets of your organization can be named (else `unknown_secret`). A secret wins over an `env` variable of the same name. Values are never stored or returned. If a secret is deleted before the sandbox starts, the sandbox ends with `secret_not_found`.
     * @param array<string,string> $tags Body param: Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
     * @param int|Omitted|null $timeout Body param: Maximum lifetime in seconds. Omitted: 300 s. `null`: no limit; the sandbox runs until it's terminated. There's no maximum. Send an explicit `null` for no limit: a client that drops null fields gets the 300 s default.
     * @param string|Omitted|null $workdir Body param: Absolute working directory (else `invalid_workdir`). Defaults to the image's WorkingDir, then `/`. Execs default to it too.
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        GPUSpec|array $gpu,
        ImageSpec|array $image,
        bool $blockNetwork = false,
        array|Omitted|null $cidrAllowlist = Omitted::VALUE,
        array|Omitted|null $command = Omitted::VALUE,
        ?array $env = null,
        int|Omitted|null $idleTimeout = Omitted::VALUE,
        string|Omitted|null $logBucket = Omitted::VALUE,
        string|Omitted|null $name = Omitted::VALUE,
        int $queueTimeout = 600,
        Omitted|TcpPortProbe|array|ExecProbe|null $readinessProbe = Omitted::VALUE,
        ?array $secrets = null,
        ?array $tags = null,
        int|Omitted|null $timeout = Omitted::VALUE,
        string|Omitted|null $workdir = Omitted::VALUE,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxRespData;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $sandboxID,
        RequestOptions|array|null $requestOptions = null
    ): SandboxRespData;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array<string,string> $tags Body param: Replaces the whole tag set; `{}` clears it. Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $sandboxID,
        array $tags,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxRespData;

    /**
     * @api
     *
     * @param string $name exact sandbox name
     * @param int $pageNumber page number (1-based)
     * @param int $pageSize number of items per page (max 100)
     * @param list<SandboxState|value-of<SandboxState>> $state One or more states (repeat the parameter). Without it, only non-terminated sandboxes are listed.
     * @param array<string,string> $tag filter by tags: `tag[<key>]=<value>`, repeatable; every given tag must match
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<Sandbox>
     *
     * @throws APIException
     */
    public function list(
        ?string $name = null,
        int $pageNumber = 1,
        int $pageSize = 20,
        ?array $state = null,
        ?array $tag = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param bool $follow Query param: `false`: one page of stored output as JSON. `true`: a Server-Sent Events stream of the stored output, then new output as it's stored, until the sandbox ends.
     * @param string $pageAfter Query param: Continue after this position (`meta.next_page_after`, or an event `id`). Omit it to start at the beginning of the retained log.
     * @param int $pageSize query param: Entries per page (max 100); `follow=false` only
     * @param LogStream|value-of<LogStream> $stream query param: Only `stdout` or only `stderr` (and the gaps that touch it), with either value of `follow`
     * @param string $lastEventID Header param: SSE resume: the last event `id` received. Same as `page[after]`, which wins when both are given.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveLogs(
        string $sandboxID,
        bool $follow = false,
        ?string $pageAfter = null,
        int $pageSize = 20,
        LogStream|string|null $stream = null,
        ?string $lastEventID = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxGetLogsResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param \DateTimeInterface $from Start of the range (RFC 3339, with a UTC offset). Default: 60 minutes before `to`, clipped to the sandbox's lifetime.
     * @param \DateTimeInterface $to End of the range (RFC 3339, with a UTC offset). Default: now, or the sandbox's end if it has ended.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveMetrics(
        string $sandboxID,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxGetMetricsResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param int $timeout Seconds to wait. The server waits at most 10 s; larger values are clamped. `0` returns at once.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveWait(
        string $sandboxID,
        int $timeout = 10,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxRespData;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param string $idempotencyKey Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function terminate(
        string $sandboxID,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxRespData;
}
