<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Maintenance\MaintenanceSweepResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\MaintenanceRawContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class MaintenanceRawService implements MaintenanceRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Removes pack files that no repository manifest of the organization names and that are older than a 24-hour grace period. Deleted repositories leave their pack files in the organization's bucket until a sweep removes them. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MaintenanceSweepResponse>
     *
     * @throws APIException
     */
    public function sweep(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'agent_repos/maintenance/sweep',
            options: $requestOptions,
            convert: MaintenanceSweepResponse::class,
        );
    }
}
