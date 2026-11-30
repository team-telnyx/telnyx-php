<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Sandboxes;

use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Sandboxes\StdinContract;

/**
 * Create, find, wait for, tag and terminate sandboxes, and close the main process's stdin.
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
     * Sends EOF to the stdin of the sandbox's main process, as the attach WebSocket's `stdin_eof` message does: the process sees it once the input already accepted has been written. Disconnecting from the attach WebSocket never sends EOF. Closing it twice changes nothing.
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param string $idempotencyKey Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function close(
        string $sandboxID,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): SandboxRespData {
        $params = array_filter(
            ['idempotencyKey' => $idempotencyKey ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->close($sandboxID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
