<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Execs\Exec;
use Telnyx\AI\Sandboxes\Execs\ExecKillParams\Signal;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\ExecStatus;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ExecsContract
{
    /**
     * @api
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
    ): ExecRespData;

    /**
     * @api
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
    ): ExecRespData;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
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
    ): ExecRespData;
}
