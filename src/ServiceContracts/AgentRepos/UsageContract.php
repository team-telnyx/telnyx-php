<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Usage\UsageGetOperationsResponse;
use Telnyx\AgentRepos\Usage\UsageListResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface UsageContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): UsageListResponse;

    /**
     * @api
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
    ): UsageGetOperationsResponse;
}
