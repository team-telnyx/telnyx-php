<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Storage\StorageListResponse;
use Telnyx\AgentRepos\Storage\StorageNewResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\StorageContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StorageService implements StorageContract
{
    /**
     * @api
     */
    public StorageRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new StorageRawService($client);
    }

    /**
     * @api
     *
     * Names a bucket in the organization's own Telnyx Cloud Storage account to hold repository data (manifests and pack files); the small records stay in the home bucket. The bucket must already exist in the account's bucket list: Agent Repos never creates a named bucket, and proves it again every 10 minutes. No access key is sent or stored; Agent Repos acts with the identity of the request's API key. Before the bucket is accepted it is probed: it must accept a write, a read, a conditional write and a list, and refuse a stale conditional write. Storage may be set only while the organization has no namespace, because data is never moved between buckets. A body with a region and no bucket keeps the home bucket.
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
    ): StorageNewResponse {
        $params = array_filter(
            ['region' => $region, 'bucket' => $bucket ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns where the organization's data lives. Every record of the organization (repository manifests and pack files, the catalog of namespaces and repositories, token digests, events and webhook settings) is kept in a bucket in the organization's own Telnyx Cloud Storage account, named `agent-repos-` followed by 20 hex characters and created on first use. When the organization has named a data bucket with `PUT /agent_repos/storage`, the answer names that bucket. An organization with no storage record answers its home bucket, with `created_by` set to `service` and no `created_at` or `verified_at`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): StorageListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes the named data bucket from the organization's storage record, so repository data is read from and written to the home bucket again. Nothing is moved between buckets. Allowed only while the organization has no namespace. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAll(requestOptions: $requestOptions);

        return $response->parse();
    }
}
