<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Storage\StorageCreateParams;
use Telnyx\AgentRepos\Storage\StorageListResponse;
use Telnyx\AgentRepos\Storage\StorageNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\StorageRawContract;

/**
 * Where the organization's data lives, usage counts and maintenance.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StorageRawService implements StorageRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Names a bucket in the organization's own Telnyx Cloud Storage account to hold repository data (manifests and pack files); the small records stay in the home bucket. The bucket must already exist in the account's bucket list: Agent Repos never creates a named bucket, and proves it again every 10 minutes. No access key is sent or stored; Agent Repos acts with the identity of the request's API key. Before the bucket is accepted it is probed: it must accept a write, a read, a conditional write and a list, and refuse a stale conditional write. Storage may be set only while the organization has no namespace, because data is never moved between buckets. A body with a region and no bucket keeps the home bucket.
     *
     * @param array{region: string, bucket?: string}|StorageCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<StorageNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|StorageCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StorageCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: 'agent_repos/storage',
            body: (object) $parsed,
            options: $options,
            convert: StorageNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns where the organization's data lives. Every record of the organization (repository manifests and pack files, the catalog of namespaces and repositories, token digests, events and webhook settings) is kept in a bucket in the organization's own Telnyx Cloud Storage account, named `agent-repos-` followed by 20 hex characters and created on first use. When the organization has named a data bucket with `PUT /agent_repos/storage`, the answer names that bucket. An organization with no storage record answers its home bucket, with `created_by` set to `service` and no `created_at` or `verified_at`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<StorageListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/storage',
            options: $requestOptions,
            convert: StorageListResponse::class,
        );
    }

    /**
     * @api
     *
     * Removes the named data bucket from the organization's storage record, so repository data is read from and written to the home bucket again. Nothing is moved between buckets. Allowed only while the organization has no namespace. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: 'agent_repos/storage',
            options: $requestOptions,
            convert: null,
        );
    }
}
