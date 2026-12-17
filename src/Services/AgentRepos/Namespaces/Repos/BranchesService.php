<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchNewResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\Repos\BranchesContract;

/**
 * Write commits and manage branches over REST.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class BranchesService implements BranchesContract
{
    /**
     * @api
     */
    public BranchesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BranchesRawService($client);
    }

    /**
     * @api
     *
     * Creates one branch, refs/heads/<name>, pointing at the commit the body's from names: a ref or a 40-hex hash; empty means HEAD, the default branch.
     *
     * @param string $name_ Path param: the name of the repository
     * @param string $namespace Path param: the namespace of the repository
     * @param string $name Body param: the new branch's name, without the refs/heads/ prefix; no empty name, no "..", no space or ~^:?*[, no backslash, no leading or trailing slash, no .lock suffix
     * @param string $from Body param: a ref or 40-character hex hash the branch starts at; empty or omitted means HEAD
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name_,
        string $namespace,
        string $name,
        ?string $from = null,
        RequestOptions|array|null $requestOptions = null,
    ): BranchNewResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'name' => $name,
                'from' => $from ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($name_, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes refs/heads/<branch> from the repository. The default branch cannot be deleted. A branch name may contain slashes.
     *
     * @param string $branch the branch to delete, without the refs/heads/ prefix; may contain slashes
     * @param string $namespace the namespace of the repository
     * @param string $name the name of the repository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $branch,
        string $namespace,
        string $name,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = ['namespace' => $namespace, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($branch, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
