<?php

declare(strict_types=1);

namespace Telnyx\Services\AI;

use Telnyx\AI\Sandboxes\GPUSpec;
use Telnyx\AI\Sandboxes\ImageSpec;
use Telnyx\AI\Sandboxes\LogStream;
use Telnyx\AI\Sandboxes\Sandbox;
use Telnyx\AI\Sandboxes\SandboxCreateParams;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse;
use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse;
use Telnyx\AI\Sandboxes\SandboxListParams;
use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\AI\Sandboxes\SandboxRetrieveLogsParams;
use Telnyx\AI\Sandboxes\SandboxRetrieveMetricsParams;
use Telnyx\AI\Sandboxes\SandboxRetrieveWaitParams;
use Telnyx\AI\Sandboxes\SandboxState;
use Telnyx\AI\Sandboxes\SandboxTerminateParams;
use Telnyx\AI\Sandboxes\SandboxUpdateParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\SandboxesRawContract;

/**
 * @phpstan-import-type GPUSpecShape from \Telnyx\AI\Sandboxes\GPUSpec
 * @phpstan-import-type ImageSpecShape from \Telnyx\AI\Sandboxes\ImageSpec
 * @phpstan-import-type ReadinessProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SandboxesRawService implements SandboxesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   gpu: GPUSpec|GPUSpecShape,
     *   image: ImageSpec|ImageSpecShape,
     *   blockNetwork?: bool,
     *   cidrAllowlist?: list<string>|null,
     *   command?: list<string>|null,
     *   env?: array<string,string>,
     *   idleTimeout?: int|null,
     *   logBucket?: string|null,
     *   name?: string|null,
     *   queueTimeout?: int,
     *   readinessProbe?: ReadinessProbeShape|null,
     *   secrets?: list<string>,
     *   tags?: array<string,string>,
     *   timeout?: int|null,
     *   workdir?: string|null,
     *   idempotencyKey?: string,
     * }|SandboxCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function create(
        array|SandboxCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ai/sandboxes',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: SandboxRespData::class,
        );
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
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function retrieve(
        string $sandboxID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s', $sandboxID],
            options: $requestOptions,
            convert: SandboxRespData::class,
        );
    }

    /**
     * @api
     *
     * Replaces the sandbox's whole tag set; `{}` clears it. Tags are the only thing you can change after create; any other field is rejected. Works on terminated sandboxes too.
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array{
     *   tags: array<string,string>, idempotencyKey?: string
     * }|SandboxUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function update(
        string $sandboxID,
        array|SandboxUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['ai/sandboxes/%1$s', $sandboxID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: SandboxRespData::class,
        );
    }

    /**
     * @api
     *
     * Lists your organization's sandboxes, newest first. Without `state`, only non-terminated sandboxes are listed; add `state=terminated` for finished ones. Filter by exact `name`, or by tags with `tag[<key>]=<value>`; every given tag must match.
     *
     * Terminated sandboxes stay readable for at least 30 days.
     *
     * @param array{
     *   name?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   state?: list<SandboxState|value-of<SandboxState>>,
     *   tag?: array<string,string>,
     * }|SandboxListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<Sandbox>>
     *
     * @throws APIException
     */
    public function list(
        array|SandboxListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/sandboxes',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: Sandbox::class,
            page: DefaultFlatPagination::class,
        );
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
     * @param array{
     *   follow?: bool,
     *   pageAfter?: string,
     *   pageSize?: int,
     *   stream?: LogStream|value-of<LogStream>,
     *   lastEventID?: string,
     * }|SandboxRetrieveLogsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxGetLogsResponse>
     *
     * @throws APIException
     */
    public function retrieveLogs(
        string $sandboxID,
        array|SandboxRetrieveLogsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxRetrieveLogsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['follow', 'pageAfter', 'pageSize', 'stream']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s/logs', $sandboxID],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['pageAfter' => 'page[after]', 'pageSize' => 'page[size]'],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['lastEventID' => 'Last-Event-ID']
            ),
            options: $options,
            convert: SandboxGetLogsResponse::class,
        );
    }

    /**
     * @api
     *
     * The latest values plus a per-minute series for a time range: CPU, memory, disk, network, and each GPU's utilization and memory. The range defaults to the last 60 minutes of the sandbox's life (up to now, or to its end) and spans at most 24 h; the series has one point per 60 s, is empty where nothing is stored, and is kept 30 days.
     *
     * CPU, network and disk are measured on the host, outside the sandbox; disk is the bytes used on `/data`, the sandbox's disk, refreshed every one to two minutes, and doesn't include the root filesystem. Memory and GPU numbers are reported from inside the sandbox. Memory, disk and GPU numbers are for display only. GPU numbers are read inside the sandbox with `nvidia-smi` about every 15 s, so they need an image with glibc. A sandbox's last few seconds, and a sandbox that lives less than about 15 s, may not be measured.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array{
     *   from?: \DateTimeInterface, to?: \DateTimeInterface
     * }|SandboxRetrieveMetricsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxGetMetricsResponse>
     *
     * @throws APIException
     */
    public function retrieveMetrics(
        string $sandboxID,
        array|SandboxRetrieveMetricsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxRetrieveMetricsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s/metrics', $sandboxID],
            query: $parsed,
            options: $options,
            convert: SandboxGetMetricsResponse::class,
        );
    }

    /**
     * @api
     *
     * Long-poll: returns as soon as the sandbox is `terminated`, or after at most 10 s, whichever comes first, always with `200` and the sandbox as it is then. If `state` isn't `terminated` yet, call again. This is how you wait for a long-running sandbox without holding one connection open.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array{timeout?: int}|SandboxRetrieveWaitParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function retrieveWait(
        string $sandboxID,
        array|SandboxRetrieveWaitParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxRetrieveWaitParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s/wait', $sandboxID],
            query: $parsed,
            options: $options,
            convert: SandboxRespData::class,
        );
    }

    /**
     * @api
     *
     * Stops the sandbox. A queued or preparing sandbox is cancelled at once. A sandbox that has been placed is stopped asynchronously: its processes get `SIGTERM`, then `SIGKILL` if they're still running after a grace period, and it reaches `terminated` with `termination_reason: terminated_by_user` and the main process's `exit_code` if it ran. The response shows the sandbox as it is now; use `GET /ai/sandboxes/{sandbox_id}/wait` to see it end.
     *
     * If the sandbox already ended on its own, its own reason stays. Terminating a terminated sandbox succeeds and changes nothing.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array{idempotencyKey?: string}|SandboxTerminateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function terminate(
        string $sandboxID,
        array|SandboxTerminateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SandboxTerminateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['ai/sandboxes/%1$s/terminate', $sandboxID],
            headers: Util::array_transform_keys(
                $parsed,
                ['idempotencyKey' => 'Idempotency-Key']
            ),
            options: $options,
            convert: SandboxRespData::class,
        );
    }
}
