<?php

declare(strict_types=1);

namespace Telnyx\Services\AI;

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
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\SandboxesContract;
use Telnyx\Services\AI\Sandboxes\ExecsService;
use Telnyx\Services\AI\Sandboxes\FilesService;
use Telnyx\Services\AI\Sandboxes\StdinService;

/**
 * @phpstan-import-type GPUSpecShape from \Telnyx\AI\Sandboxes\GPUSpec
 * @phpstan-import-type ImageSpecShape from \Telnyx\AI\Sandboxes\ImageSpec
 * @phpstan-import-type ReadinessProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SandboxesService implements SandboxesContract
{
    /**
     * @api
     */
    public SandboxesRawService $raw;

    /**
     * @api
     */
    public ExecsService $execs;

    /**
     * @api
     */
    public FilesService $files;

    /**
     * @api
     */
    public StdinService $stdin;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SandboxesRawService($client);
        $this->execs = new ExecsService($client);
        $this->files = new FilesService($client);
        $this->stdin = new StdinService($client);
    }

    /**
     * @api
     *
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
    ): SandboxRespData {
        $params = array_filter(
            [
                'gpu' => $gpu,
                'image' => $image,
                'blockNetwork' => $blockNetwork,
                'cidrAllowlist' => $cidrAllowlist,
                'command' => $command,
                'env' => $env ?? Omitted::VALUE,
                'idleTimeout' => $idleTimeout,
                'logBucket' => $logBucket,
                'name' => $name,
                'queueTimeout' => $queueTimeout,
                'readinessProbe' => $readinessProbe,
                'secrets' => $secrets ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
                'timeout' => $timeout,
                'workdir' => $workdir,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one sandbox: its `state`, `termination_reason`, `exit_code` and `ready`, what was requested, and what was resolved. Poll it to follow a sandbox starting up (`state: running`, `ready: true`).
     *
     * Terminated sandboxes stay readable for at least 30 days.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $sandboxID,
        RequestOptions|array|null $requestOptions = null
    ): SandboxRespData {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($sandboxID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces the sandbox's whole tag set; `{}` clears it. Tags are the only thing you can change after create; any other field is rejected. Works on terminated sandboxes too.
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
    ): SandboxRespData {
        $params = array_filter(
            ['tags' => $tags, 'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists your organization's sandboxes, newest first. Without `state`, only non-terminated sandboxes are listed; add `state=terminated` for finished ones. Filter by exact `name`, or by tags with `tag[<key>]=<value>`; every given tag must match.
     *
     * Terminated sandboxes stay readable for at least 30 days.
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
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'name' => $name ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'state' => $state ?? Omitted::VALUE,
                'tag' => $tag ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * The output (stdout and stderr) of the sandbox's main process. Exec output isn't included; read it through the exec attach WebSocket.
     *
     * - **`follow=false` (default):** one page of stored output as JSON, in order. Paging uses a cursor, not page numbers, because the log keeps growing: pass `meta.next_page_after` as `page[after]` for the next page. `meta.next_page_after` is `null` once you've reached the end of what's stored so far; keep your last position to poll a running sandbox.
     * - **`follow=true`:** a Server-Sent Events stream (`text/event-stream`): the output stored so far, then new output a few seconds after the sandbox prints it. Every `log` and `gap` event's `id` is a position: after a cut connection (e.g. the edge proxy's ~600 s connection limit), reconnect with `Last-Event-ID` (or `page[after]`) to continue without gaps or duplicates. A heartbeat comment arrives every 30 s. Once the sandbox has ended and every stored line was sent, an `end` event says how its log ended: `complete`, `incomplete` (with `reason`), or `settling` (a later read may return more); then the stream closes. A sandbox that hasn't ended, queued ones included, never gets `end`.
     *
     * Every line names its stream, and `stream=stdout|stderr` keeps only that stream's lines (and the gaps that touch it), with either value of `follow`. Lines are in the order they were stored, which closely follows the order the sandbox printed them (lines a few seconds apart can interleave); each carries the time it was written, to the nanosecond. Lines are cut at 256 KiB, and bytes that weren't valid UTF-8 appear as U+FFFD.
     *
     * Output that isn't available is shown in place as a `gap` entry, never skipped, with its reason: `expired` (past its retention, or removed or changed in your bucket), `log_bucket_unavailable` (your bucket couldn't be written) or `size_cap_reached`. A position that isn't one this API returned is a `422`.
     *
     * The logs are stored in your own Cloud Storage bucket (the sandbox's `log_bucket`), where you can also read them with any S3 tool: under `sandboxes/{sandbox_id}/`, zstd-compressed NDJSON objects, one record per line, `{"ts": …, "stream": "stdout"|"stderr", "line": …}`: chunk objects (`chunks/<sha256>.ndjson.zst`) while the sandbox runs, then the whole log as `logs-<id>-<nnnn>.ndjson.zst`.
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
    ): SandboxGetLogsResponse {
        $params = array_filter(
            [
                'follow' => $follow,
                'pageAfter' => $pageAfter ?? Omitted::VALUE,
                'pageSize' => $pageSize,
                'stream' => $stream ?? Omitted::VALUE,
                'lastEventID' => $lastEventID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveLogs($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * The latest values plus a per-minute series for a time range: CPU, memory, disk, network, and each GPU's utilization and memory. The range defaults to the last 60 minutes of the sandbox's life (up to now, or to its end) and spans at most 24 h; the series has one point per 60 s, is empty where nothing is stored, and is kept 30 days.
     *
     * CPU, network and disk are measured on the host, outside the sandbox; disk is the bytes used on `/data`, the sandbox's disk, refreshed every one to two minutes, and doesn't include the root filesystem. Memory and GPU numbers are reported from inside the sandbox. Memory, disk and GPU numbers are for display only. GPU numbers are read inside the sandbox with `nvidia-smi` about every 15 s, so they need an image with glibc. A sandbox's last few seconds, and a sandbox that lives less than about 15 s, may not be measured.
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
    ): SandboxGetMetricsResponse {
        $params = array_filter(
            ['from' => $from ?? Omitted::VALUE, 'to' => $to ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveMetrics($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Long-poll: returns as soon as the sandbox is `terminated`, or after at most 10 s, whichever comes first, always with `200` and the sandbox as it is then. If `state` isn't `terminated` yet, call again. This is how you wait for a long-running sandbox without holding one connection open.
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
    ): SandboxRespData {
        $params = ['timeout' => $timeout];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveWait($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stops the sandbox. A queued or preparing sandbox is cancelled at once. A sandbox that has been placed is stopped asynchronously: its processes get `SIGTERM`, then `SIGKILL` if they're still running after a grace period, and it reaches `terminated` with `termination_reason: terminated_by_user` and the main process's `exit_code` if it ran. The response shows the sandbox as it is now; use `GET /ai/sandboxes/{sandbox_id}/wait` to see it end.
     *
     * If the sandbox already ended on its own, its own reason stays. Terminating a terminated sandbox succeeds and changes nothing.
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
    ): SandboxRespData {
        $params = array_filter(
            ['idempotencyKey' => $idempotencyKey ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->terminate($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
