<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Execs\Exec;
use Telnyx\AI\Sandboxes\Execs\ExecKillParams\Signal;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\ExecStatus;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\ExecsContract;
use Telnyx\Services\AI\Sandboxes\Execs\StdinService;

/**
 * Run commands in a running sandbox.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ExecsService implements ExecsContract
{
    /**
     * @api
     */
    public ExecsRawService $raw;

    /**
     * @api
     */
    public StdinService $stdin;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ExecsRawService($client);
        $this->stdin = new StdinService($client);
    }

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
     * @param list<string> $command Body param: Argv to run, e.g. `["python", "train.py"]`: at most 4096 arguments, each at most 131071 bytes in UTF-8, at most 1 MiB in total, with no NUL byte (else `invalid_command`).
     * @param array<string,string> $env Body param: Extra environment variables on top of the sandbox's environment. Same rules as on create: POSIX names, no `TELNYX_SANDBOX_` prefix, size limits (else `invalid_env`).
     * @param int|Omitted|null $timeout Body param: Stop the process after this many seconds (status `terminated`, reason `timeout`). Default: no limit. At most 2147483647 (about 68 years); it never outlives the sandbox.
     * @param string|Omitted|null $workdir Body param: Absolute working directory (else `invalid_workdir`). Defaults to the sandbox's working directory.
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $sandboxID,
        array $command,
        ?array $env = null,
        int|Omitted|null $timeout = Omitted::VALUE,
        string|Omitted|null $workdir = Omitted::VALUE,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): ExecRespData {
        $params = array_filter(
            [
                'command' => $command,
                'env' => $env ?? Omitted::VALUE,
                'timeout' => $timeout,
                'workdir' => $workdir,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the exec: `status`, `exit_code` and `reason`. With `wait`, it's a long-poll: it returns as soon as the exec has ended, or after at most 10 s, always with `200`; call again until `status` is `exited`, `failed` or `terminated`. If the sandbox can't answer, you get the last known state.
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param int $wait Query param: Seconds to wait for the exec to end. `0` (default) returns at once; the server waits at most 10 s and clamps larger values.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $execID,
        string $sandboxID,
        int $wait = 0,
        RequestOptions|array|null $requestOptions = null,
    ): ExecRespData {
        $params = ['sandboxID' => $sandboxID, 'wait' => $wait];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($execID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the sandbox's execs, newest first, optionally filtered by `status`. Works on terminated sandboxes too, while they're readable. A status here may lag the process by up to about 15 s; `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}` asks the sandbox.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param int $pageNumber page number (1-based)
     * @param int $pageSize number of items per page (max 100)
     * @param list<ExecStatus|value-of<ExecStatus>> $status one or more statuses (repeat the parameter)
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<Exec>
     *
     * @throws APIException
     */
    public function list(
        string $sandboxID,
        int $pageNumber = 1,
        int $pageSize = 20,
        ?array $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'status' => $status ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param Signal|value-of<Signal> $signal body param: Default `SIGKILL`
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function kill(
        string $execID,
        string $sandboxID,
        Signal|string $signal = 'SIGKILL',
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): ExecRespData {
        $params = array_filter(
            [
                'sandboxID' => $sandboxID,
                'signal' => $signal,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->kill($execID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
