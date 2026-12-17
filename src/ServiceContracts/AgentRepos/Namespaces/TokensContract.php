<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams\Scope;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface TokensContract
{
    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repository the token may act on
     * @param string $repo the name of the repository the token may act on
     * @param Scope|value-of<Scope> $scope What the token lets a git client do; read or write. The default is write.
     * @param int $ttl The lifetime of the token, in seconds; between 60 and one year. The default is 86400, one day.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        string $repo,
        Scope|string $scope = 'write',
        int $ttl = 86400,
        RequestOptions|array|null $requestOptions = null,
    ): TokenNewResponse;

    /**
     * @api
     *
     * @param string $id the identifier of the token to revoke
     * @param string $namespace the namespace of the request
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): TokenDeleteResponse;
}
