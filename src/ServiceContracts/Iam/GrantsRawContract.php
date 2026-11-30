<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Grants\GrantCreateParams;
use Telnyx\Iam\Grants\GrantListParams;
use Telnyx\Iam\Grants\IamGrant;
use Telnyx\Iam\Grants\IamGrantResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface GrantsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|GrantCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamGrantResponse>
     *
     * @throws APIException
     */
    public function create(
        array|GrantCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|GrantListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamGrant>>
     *
     * @throws APIException
     */
    public function list(
        array|GrantListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the grant's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamGrantResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
