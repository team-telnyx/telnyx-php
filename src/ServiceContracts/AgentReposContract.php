<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\AgentRepos\AgentRepoGetEventsResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface AgentReposContract
{
    /**
     * @api
     *
     * @param string $cursor the next_cursor of the previous answer, to read the next page
     * @param int $limit How many events to return, from 1 to 200. Defaults to 50.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveEvents(
        ?string $cursor = null,
        int $limit = 50,
        RequestOptions|array|null $requestOptions = null,
    ): AgentRepoGetEventsResponse;
}
