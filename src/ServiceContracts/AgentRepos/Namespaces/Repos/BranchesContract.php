<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\Branches\BranchNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface BranchesContract
{
    /**
     * @api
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
    ): BranchNewResponse;

    /**
     * @api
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
    ): mixed;
}
