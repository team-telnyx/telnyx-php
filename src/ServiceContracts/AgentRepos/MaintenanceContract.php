<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Maintenance\MaintenanceSweepResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface MaintenanceContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function sweep(
        RequestOptions|array|null $requestOptions = null
    ): MaintenanceSweepResponse;
}
