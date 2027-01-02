<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams\Storage;
use Telnyx\AgentRepos\Namespaces\NamespaceGetResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceListResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceNewResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\NamespacesContract;
use Telnyx\Services\AgentRepos\Namespaces\ReposService;
use Telnyx\Services\AgentRepos\Namespaces\TokensService;

/**
 * Groups of repositories in an organization.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class NamespacesService implements NamespacesContract
{
    /**
     * @api
     */
    public NamespacesRawService $raw;

    /**
     * @api
     */
    public ReposService $repos;

    /**
     * @api
     */
    public TokensService $tokens;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new NamespacesRawService($client);
        $this->repos = new ReposService($client);
        $this->tokens = new TokensService($client);
    }

    /**
     * @api
     *
     * Creates a namespace, a named group of repositories, in the organization. Names are 2 to 63 characters of letters, digits, `.`, `_` and `-`, start with a letter or digit, and are unique within the organization. Creating a repository in a namespace that does not exist also creates it.
     *
     * @param string $namespace the name of the namespace to create
     * @param string $region empty, "us" or "eu"
     * @param Storage|value-of<Storage> $storage Where the namespace's repositories are stored. Always `customer`: repositories live in a bucket in the organization's own Telnyx Cloud Storage account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        ?string $region = null,
        Storage|string $storage = 'customer',
        RequestOptions|array|null $requestOptions = null,
    ): NamespaceNewResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'region' => $region ?? Omitted::VALUE,
                'storage' => $storage,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one namespace of the organization.
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): NamespaceGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($namespace, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the namespaces of the organization in ascending name order, one page at a time. Pass `meta.next_cursor` as `cursor` for the next page; an empty `next_cursor` marks the last page.
     *
     * @param string $cursor the next_cursor of a previous page; absent for the first page
     * @param int $limit page size, an integer from 1 to 200; the default is 50
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        int $limit = 50,
        RequestOptions|array|null $requestOptions = null,
    ): NamespaceListResponse {
        $params = array_filter(
            ['cursor' => $cursor ?? Omitted::VALUE, 'limit' => $limit],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a namespace that holds no repositories. A namespace that still contains repositories answers `409`.
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($namespace, requestOptions: $requestOptions);

        return $response->parse();
    }
}
