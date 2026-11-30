<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\SttIntegrations\CommunitySttEngine;
use Telnyx\SttIntegrations\SttIntegrationCreateParams;
use Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse;
use Telnyx\SttIntegrations\SttIntegrationListParams;
use Telnyx\SttIntegrations\SttIntegrationListResponse;
use Telnyx\SttIntegrations\SttIntegrationReplaceParams;
use Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams;
use Telnyx\SttIntegrations\SttIntegrationUpdateParams;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SttIntegrationsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|SttIntegrationCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function create(
        array|SttIntegrationCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param array<string,mixed>|SttIntegrationUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|SttIntegrationUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SttIntegrationListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SttIntegrationListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|SttIntegrationListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param array<string,mixed>|SttIntegrationReplaceParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function replace(
        string $id,
        array|SttIntegrationReplaceParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SttIntegrationRetrieveDiscoverableParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SttIntegrationGetDiscoverableResponse>
     *
     * @throws APIException
     */
    public function retrieveDiscoverable(
        array|SttIntegrationRetrieveDiscoverableParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
