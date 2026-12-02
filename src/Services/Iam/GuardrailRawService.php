<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\GuardrailRawContract;

/**
 * Statements on the whole organization that every request must pass while IAM is enabled, the owner's included.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class GuardrailRawService implements GuardrailRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Deletes every statement of the organization's guardrail, so the organization has no guardrail.
     *
     * Its action is `iam_guardrail.update`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: 'iam/guardrail',
            options: $requestOptions,
            convert: null,
        );
    }
}
