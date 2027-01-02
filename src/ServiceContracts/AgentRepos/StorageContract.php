<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Storage\StorageListResponse;
use Telnyx\AgentRepos\Storage\StorageNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StorageContract
{
    /**
     * @api
     *
     * @param string $region the Telnyx Cloud Storage region of the bucket: `us-central-1`, `us-east-1` or `us-west-1`
     * @param string $bucket The name of an existing bucket in the organization's account: 3 to 63 characters of lowercase letters, digits, dots and dashes, starting and ending with a letter or digit, and not shaped like an IP address. Omit it to keep the home bucket.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $region,
        ?string $bucket = null,
        RequestOptions|array|null $requestOptions = null,
    ): StorageNewResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): StorageListResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): mixed;
}
