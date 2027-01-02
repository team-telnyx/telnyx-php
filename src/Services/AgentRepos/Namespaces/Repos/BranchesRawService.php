<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchCreateParams;
use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchDeleteParams;
use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\Repos\BranchesRawContract;

/**
 * Write commits and manage branches over REST.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class BranchesRawService implements BranchesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates one branch, refs/heads/<name>, pointing at the commit the body's from names: a ref or a 40-hex hash; empty means HEAD, the default branch.
     *
     * @param string $name_ Path param: the name of the repository
     * @param array{
     *   namespace: string, name: string, from?: string
     * }|BranchCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BranchNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $name_,
        array|BranchCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BranchCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/branches', $namespace, $name_,
            ],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: BranchNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Removes refs/heads/<branch> from the repository. The default branch cannot be deleted. A branch name may contain slashes.
     *
     * @param string $branch the branch to delete, without the refs/heads/ prefix; may contain slashes
     * @param array{namespace: string, name: string}|BranchDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $branch,
        array|BranchDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BranchDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $name = $parsed['name'];
        unset($parsed['name']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/branches/%3$s',
                $namespace,
                $name,
                $branch,
            ],
            options: $options,
            convert: null,
        );
    }
}
