<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentGateways;

use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificate;
use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificateResponse;
use Telnyx\AgentGateways\CaCertificates\CaCertificateCreateParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateDeleteParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateListParams;
use Telnyx\AgentGateways\CaCertificates\CaCertificateRetrieveParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentGateways\CaCertificatesRawContract;

/**
 * Custom CA certificates an instance trusts for outbound HTTPS calls.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class CaCertificatesRawService implements CaCertificatesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Adds a PEM-encoded CA certificate to the instance's trust store. One CA list applies to the whole instance (up to 10 certificates) and is trusted for every outbound HTTPS call the gateway makes. Adding a certificate restarts the gateway once and takes effect within about two minutes. Instances on a chart before `0.3.21` need an upgrade first.
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param array{
     *   certificate: string, name: string
     * }|CaCertificateCreateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = CaCertificateCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['agent_gateways/%1$s/ca_certificates', $instanceID],
            body: (object) $parsed,
            options: $options,
            convert: AgentGatewayCaCertificateResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns one CA certificate trusted by the instance.
     *
     * @param string $certificateID the CA certificate's `id`
     * @param array{instanceID: string}|CaCertificateRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = CaCertificateRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $instanceID = $parsed['instanceID'];
        unset($parsed['instanceID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_gateways/%1$s/ca_certificates/%2$s', $instanceID, $certificateID,
            ],
            options: $options,
            convert: AgentGatewayCaCertificateResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the custom CA certificates the instance trusts for outbound HTTPS calls, oldest first, one page at a time.
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param array{pageNumber?: int, pageSize?: int}|CaCertificateListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = CaCertificateListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_gateways/%1$s/ca_certificates', $instanceID],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: AgentGatewayCaCertificate::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Removes a CA certificate from the instance and returns it as it was. The gateway restarts once and stops trusting it within about two minutes.
     *
     * @param string $certificateID the CA certificate's `id`
     * @param array{instanceID: string}|CaCertificateDeleteParams $params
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
    ): BaseResponse {
        [$parsed, $options] = CaCertificateDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $instanceID = $parsed['instanceID'];
        unset($parsed['instanceID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'agent_gateways/%1$s/ca_certificates/%2$s', $instanceID, $certificateID,
            ],
            options: $options,
            convert: AgentGatewayCaCertificateResponse::class,
        );
    }
}
