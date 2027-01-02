<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Usage\UsageGetOperationsResponse;
use Telnyx\AgentRepos\Usage\UsageListResponse;
use Telnyx\AgentRepos\Usage\UsageRetrieveOperationsParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\UsageRawContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class UsageRawService implements UsageRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns the stored usage of the request's organization: the number of namespaces, repositories, object files and stored bytes.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UsageListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/usage',
            options: $requestOptions,
            convert: UsageListResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns how often each billable operation was counted for the request's organization, added up over a time range. The range defaults to the current calendar month so far, from to the first of the month at 00:00 UTC; to defaults to now. from and to are RFC 3339 times, a to before from or a range over 92 days is refused.
     *
     * @param array{
     *   from?: \DateTimeInterface, to?: \DateTimeInterface
     * }|UsageRetrieveOperationsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UsageGetOperationsResponse>
     *
     * @throws APIException
     */
    public function retrieveOperations(
        array|UsageRetrieveOperationsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UsageRetrieveOperationsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/usage/operations',
            query: $parsed,
            options: $options,
            convert: UsageGetOperationsResponse::class,
        );
    }
}
