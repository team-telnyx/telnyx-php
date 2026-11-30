<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StdinContract
{
    /**
     * @api
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function close(
        string $execID,
        string $sandboxID,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): ExecRespData;
}
