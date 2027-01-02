<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\AgentRepos\AgentRepoGetEventsResponse;
use Telnyx\AgentRepos\AgentRepoRetrieveEventsParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface AgentReposRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AgentRepoRetrieveEventsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AgentRepoGetEventsResponse>
     *
     * @throws APIException
     */
    public function retrieveEvents(
        array|AgentRepoRetrieveEventsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
