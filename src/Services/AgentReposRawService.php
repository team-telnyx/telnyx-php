<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\AgentRepos\AgentRepoGetEventsResponse;
use Telnyx\AgentRepos\AgentRepoRetrieveEventsParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentReposRawContract;

/**
 * Push and import events, and their signed webhook delivery.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AgentReposRawService implements AgentReposRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns the organization's events oldest first, paged with a cursor. limit is 1 to 200 and defaults to 50.
     *
     * @param array{cursor?: string, limit?: int}|AgentRepoRetrieveEventsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AgentRepoGetEventsResponse>
     *
     * @throws APIException
     */
    public function retrieveEvents(
        array|AgentRepoRetrieveEventsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AgentRepoRetrieveEventsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/events',
            query: $parsed,
            options: $options,
            convert: AgentRepoGetEventsResponse::class,
        );
    }
}
