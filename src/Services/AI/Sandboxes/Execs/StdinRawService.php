<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\Stdin\StdinCloseParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\Execs\StdinRawContract;

/**
 * Run commands in a running sandbox.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StdinRawService implements StdinRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Sends EOF to the exec's stdin, as the exec attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting never sends EOF; a process reading stdin keeps waiting until you call this. Closing it twice, or on an exec that ended, changes nothing.
     *
     * An exec still `starting` is started first. While your organization's sandboxes are disabled, that's refused with `sandboxes_disabled`.
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array{
     *   sandboxID: string, idempotencyKey?: string
     * }|StdinCloseParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function close(
        string $execID,
        array|StdinCloseParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StdinCloseParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sandboxID = $parsed['sandboxID'];
        unset($parsed['sandboxID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['ai/sandboxes/%1$s/execs/%2$s/stdin/close', $sandboxID, $execID],
            headers: Util::array_transform_keys(
                $parsed,
                ['idempotencyKey' => 'Idempotency-Key']
            ),
            options: $options,
            convert: ExecRespData::class,
        );
    }
}
