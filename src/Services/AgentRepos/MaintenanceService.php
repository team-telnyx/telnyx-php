<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Maintenance\MaintenanceSweepResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\MaintenanceContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class MaintenanceService implements MaintenanceContract
{
    /**
     * @api
     */
    public MaintenanceRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new MaintenanceRawService($client);
    }

    /**
     * @api
     *
     * Removes pack files that no repository manifest of the organization names and that are older than a 24-hour grace period. Deleted repositories leave their pack files in the organization's bucket until a sweep removes them. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function sweep(
        RequestOptions|array|null $requestOptions = null
    ): MaintenanceSweepResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->sweep(requestOptions: $requestOptions);

        return $response->parse();
    }
}
