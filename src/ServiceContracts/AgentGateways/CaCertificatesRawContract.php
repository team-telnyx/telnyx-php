<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentGateways;

use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificate;
use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificateResponse;
use Telnyx\AgentGateways\CaCertificates\CaCertificateCreateParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateDeleteParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateListParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateRetrieveParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface CaCertificatesRawContract
{
    /**
     * @api
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param array<string,mixed>|CaCertificateCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AgentGatewayCaCertificateResponse>
     *
     * @throws APIException
     */
    public function create(
        string $instanceID,
        array|CaCertificateCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $certificateID the CA certificate's `id`
     * @param array<string,mixed>|CaCertificateRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AgentGatewayCaCertificateResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $certificateID,
        array|CaCertificateRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param array<string,mixed>|CaCertificateListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<AgentGatewayCaCertificate>>
     *
     * @throws APIException
     */
    public function list(
        string $instanceID,
        array|CaCertificateListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $certificateID the CA certificate's `id`
     * @param array<string,mixed>|CaCertificateDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AgentGatewayCaCertificateResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $certificateID,
        array|CaCertificateDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
