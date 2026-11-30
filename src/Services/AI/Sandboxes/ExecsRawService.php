<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Execs\Exec;
use Telnyx\AI\Sandboxes\Execs\ExecCreateParams;
use Telnyx\AI\Sandboxes\Execs\ExecKillParams;
use Telnyx\AI\Sandboxes\Execs\ExecKillParams\Signal;
use Telnyx\AI\Sandboxes\Execs\ExecListParams;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\ExecRetrieveParams;
use Telnyx\AI\Sandboxes\Execs\ExecStatus;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\ExecsRawContract;

/**
 * Run commands in a running sandbox.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ExecsRawService implements ExecsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Starts a command inside a running sandbox and returns the exec at once: `running`, or `exited` with its `exit_code` if it already finished. It doesn't wait for the command or stream its output: attach to the exec's WebSocket for its output and stdin, or wait for the exit code with `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}?wait=…`.
     *
     * If the sandbox can't confirm the start within a few seconds (it may still be starting up), the exec comes back `starting`, and the start completes in the background: follow it with `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}`. A start that can't be confirmed within 5 minutes ends `failed` with reason `agent_unavailable`.
     *
     * The process keeps running when you disconnect. It uses the sandbox's working directory and environment unless you override them.
     *
     * Send an `Idempotency-Key`: a retry with the same key returns the same exec instead of starting the command twice, and completes a start that was still `starting`.
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array{
     *   command: list<string>,
     *   env?: array<string,string>,
     *   timeout?: int|null,
     *   workdir?: string|null,
     *   idempotencyKey?: string,
     * }|ExecCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function create(
        string $sandboxID,
        array|ExecCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExecCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['ai/sandboxes/%1$s/execs', $sandboxID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: ExecRespData::class,
        );
    }

    /**
     * @api
     *
     * Returns the exec: `status`, `exit_code` and `reason`. With `wait`, it's a long-poll: it returns as soon as the exec has ended, or after at most 10 s, always with `200`; call again until `status` is `exited`, `failed` or `terminated`. If the sandbox can't answer, you get the last known state.
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array{sandboxID: string, wait?: int}|ExecRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function retrieve(
        string $execID,
        array|ExecRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExecRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sandboxID = $parsed['sandboxID'];
        unset($parsed['sandboxID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s/execs/%2$s', $sandboxID, $execID],
            query: $parsed,
            options: $options,
            convert: ExecRespData::class,
        );
    }

    /**
     * @api
     *
     * Lists the sandbox's execs, newest first, optionally filtered by `status`. Works on terminated sandboxes too, while they're readable. A status here may lag the process by up to about 15 s; `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}` asks the sandbox.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array{
     *   pageNumber?: int,
     *   pageSize?: int,
     *   status?: list<ExecStatus|value-of<ExecStatus>>,
     * }|ExecListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<Exec>>
     *
     * @throws APIException
     */
    public function list(
        string $sandboxID,
        array|ExecListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExecListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/sandboxes/%1$s/execs', $sandboxID],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: Exec::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Sends a signal to the exec's process group (default `SIGKILL`). It's asynchronous: the response shows the exec as it is right after; with `SIGKILL` it ends shortly after with `status` `exited` and `exit_code` 137 (128 + the signal number). Signalling an exec that already ended changes nothing.
     *
     * An exec still `starting` can only be cancelled: `SIGKILL` makes sure the command never runs (it ends `failed` with reason `cancelled`); another signal gets `exec_not_started`. Retry once it's `running`.
     *
     * With an `Idempotency-Key`, a retry replays the first answer. Two overlapping requests with the same key may both deliver the signal.
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array{
     *   sandboxID: string, signal?: Signal|value-of<Signal>, idempotencyKey?: string
     * }|ExecKillParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function kill(
        string $execID,
        array|ExecKillParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExecKillParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sandboxID = $parsed['sandboxID'];
        unset($parsed['sandboxID']);
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['ai/sandboxes/%1$s/execs/%2$s/kill', $sandboxID, $execID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                array_diff_key($parsed, array_flip(array_keys($header_params))),
                array_flip(['sandboxID']),
            ),
            options: $options,
            convert: ExecRespData::class,
        );
    }
}
