<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\APIKeys;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScopeResponse;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeDeleteParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeListParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ScopesRawContract
{
    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param array<string,mixed>|ScopeCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|ScopeCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $scopeID path param: The scope statement's ID
     * @param array<string,mixed>|ScopeUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function update(
        string $scopeID,
        array|ScopeUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param array<string,mixed>|ScopeListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<APIKeyScope>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|ScopeListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $scopeID the scope statement's ID
     * @param array<string,mixed>|ScopeDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $scopeID,
        array|ScopeDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
