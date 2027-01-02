<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams\Storage;
use Telnyx\AgentRepos\Namespaces\NamespaceGetResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceListResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface NamespacesContract
{
    /**
     * @api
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
    ): NamespaceNewResponse;

    /**
     * @api
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): NamespaceGetResponse;

    /**
     * @api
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
    ): NamespaceListResponse;

    /**
     * @api
     *
     * @param string $namespace the name of the namespace
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $namespace,
        RequestOptions|array|null $requestOptions = null
    ): mixed;
}
