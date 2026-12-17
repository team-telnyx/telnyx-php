<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchCreateParams;
use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchDeleteParams;
use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface BranchesRawContract
{
    /**
     * @api
     *
     * @param string $name_ Path param: the name of the repository
     * @param array<string,mixed>|BranchCreateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $branch the branch to delete, without the refs/heads/ prefix; may contain slashes
     * @param array<string,mixed>|BranchDeleteParams $params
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
    ): BaseResponse;
}
