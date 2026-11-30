<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\Execs\StdinContract;

/**
 * Run commands in a running sandbox.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StdinService implements StdinContract
{
    /**
     * @api
     */
    public StdinRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new StdinRawService($client);
    }

    /**
     * @api
     *
     * Sends EOF to the exec's stdin, as the exec attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting never sends EOF; a process reading stdin keeps waiting until you call this. Closing it twice, or on an exec that ended, changes nothing.
     *
     * An exec still `starting` is started first. While your organization's sandboxes are disabled, that's refused with `sandboxes_disabled`.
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
    ): ExecRespData {
        $params = array_filter(
            [
                'sandboxID' => $sandboxID,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->close($execID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
