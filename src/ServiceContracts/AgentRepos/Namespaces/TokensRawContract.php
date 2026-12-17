<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteParams;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface TokensRawContract
{
    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repository the token may act on
     * @param array<string,mixed>|TokenCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        array|TokenCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the identifier of the token to revoke
     * @param array<string,mixed>|TokenDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        array|TokenDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
