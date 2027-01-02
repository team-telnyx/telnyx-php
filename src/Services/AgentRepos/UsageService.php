<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Usage\UsageGetOperationsResponse;
use Telnyx\AgentRepos\Usage\UsageListResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\UsageContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class UsageService implements UsageContract
{
    /**
     * @api
     */
    public UsageRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UsageRawService($client);
    }

    /**
     * @api
     *
     * Returns the stored usage of the request's organization: the number of namespaces, repositories, object files and stored bytes.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): UsageListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns how often each billable operation was counted for the request's organization, added up over a time range. The range defaults to the current calendar month so far, from to the first of the month at 00:00 UTC; to defaults to now. from and to are RFC 3339 times, a to before from or a range over 92 days is refused.
     *
     * @param \DateTimeInterface $from The start of the range, an RFC 3339 time. Defaults to the first day of the current month at 00:00 UTC.
     * @param \DateTimeInterface $to The end of the range, an RFC 3339 time. Defaults to now.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveOperations(
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        RequestOptions|array|null $requestOptions = null,
    ): UsageGetOperationsResponse {
        $params = array_filter(
            ['from' => $from ?? Omitted::VALUE, 'to' => $to ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveOperations(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
