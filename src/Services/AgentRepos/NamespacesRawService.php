<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams;
use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams\Storage;
use Telnyx\AgentRepos\Namespaces\NamespaceGetResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceListParams;
use Telnyx\AgentRepos\Namespaces\NamespaceListResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\NamespacesRawContract;

/**
 * Groups of repositories in an organization.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class NamespacesRawService implements NamespacesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a namespace, a named group of repositories, in the organization. Names are 2 to 63 characters of letters, digits, `.`, `_` and `-`, start with a letter or digit, and are unique within the organization. Creating a repository in a namespace that does not exist also creates it.
     *
     * @param array{
     *   namespace: string, region?: string, storage?: Storage|value-of<Storage>
     * }|NamespaceCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NamespaceNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|NamespaceCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = NamespaceCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'agent_repos/namespaces',
            body: (object) $parsed,
            options: $options,
            convert: NamespaceNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns one namespace of the organization.
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NamespaceGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s', $namespace],
            options: $requestOptions,
            convert: NamespaceGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the namespaces of the organization in ascending name order, one page at a time. Pass `meta.next_cursor` as `cursor` for the next page; an empty `next_cursor` marks the last page.
     *
     * @param array{cursor?: string, limit?: int}|NamespaceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NamespaceListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|NamespaceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = NamespaceListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/namespaces',
            query: $parsed,
            options: $options,
            convert: NamespaceListResponse::class,
        );
    }

    /**
     * @api
     *
     * Deletes a namespace that holds no repositories. A namespace that still contains repositories answers `409`.
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['agent_repos/namespaces/%1$s', $namespace],
            options: $requestOptions,
            convert: null,
        );
    }
}
