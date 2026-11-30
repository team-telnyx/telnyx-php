<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes;

use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\AI\Sandboxes\Stdin\StdinCloseParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\StdinRawContract;

/**
 * Create, find, wait for, tag and terminate sandboxes, and close the main process's stdin.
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
     * Sends EOF to the stdin of the sandbox's main process, as the attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting from the attach WebSocket never sends EOF. Closing it twice changes nothing.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array{idempotencyKey?: string}|StdinCloseParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function close(
        string $sandboxID,
        array|StdinCloseParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StdinCloseParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['ai/sandboxes/%1$s/stdin/close', $sandboxID],
            headers: Util::array_transform_keys(
                $parsed,
                ['idempotencyKey' => 'Idempotency-Key']
            ),
            options: $options,
            convert: SandboxRespData::class,
        );
    }
}
