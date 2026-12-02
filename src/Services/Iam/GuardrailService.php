<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\GuardrailContract;
use Telnyx\Services\Iam\Guardrail\StatementsService;

/**
 * Statements on the whole organization that every request must pass while IAM is enabled, the owner's included.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class GuardrailService implements GuardrailContract
{
    /**
     * @api
     */
    public GuardrailRawService $raw;

    /**
     * @api
     */
    public StatementsService $statements;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new GuardrailRawService($client);
        $this->statements = new StatementsService($client);
    }

    /**
     * @api
     *
     * Deletes every statement of the organization's guardrail, so the organization has no guardrail.
     *
     * Its action is `iam_guardrail.update`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAll(requestOptions: $requestOptions);

        return $response->parse();
    }
}
