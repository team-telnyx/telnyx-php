<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Namespaces\NamespaceCreateParams;
use Telnyx\AgentRepos\Namespaces\NamespaceGetResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceListParams;
use Telnyx\AgentRepos\Namespaces\NamespaceListResponse;
use Telnyx\AgentRepos\Namespaces\NamespaceNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface NamespacesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|NamespaceCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NamespaceNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|NamespaceCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|NamespaceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NamespaceListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|NamespaceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;
}
