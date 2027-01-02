<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentGateways;

use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificate;
use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificateResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface CaCertificatesContract
{
    /**
     * @api
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param string $certificate A single PEM-encoded X.509 CA certificate (`-----BEGIN CERTIFICATE-----` ... `-----END CERTIFICATE-----`).
     * @param string $name a human-readable label for the CA certificate
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $instanceID,
        string $certificate,
        string $name,
        RequestOptions|array|null $requestOptions = null,
    ): AgentGatewayCaCertificateResponse;

    /**
     * @api
     *
     * @param string $certificateID the CA certificate's `id`
     * @param string $instanceID the Agent Gateway's `id`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $certificateID,
        string $instanceID,
        RequestOptions|array|null $requestOptions = null,
    ): AgentGatewayCaCertificateResponse;

    /**
     * @api
     *
     * @param string $instanceID the Agent Gateway's `id`
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<AgentGatewayCaCertificate>
     *
     * @throws APIException
     */
    public function list(
        string $instanceID,
        int $pageNumber = 1,
        int $pageSize = 50,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $certificateID the CA certificate's `id`
     * @param string $instanceID the Agent Gateway's `id`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $certificateID,
        string $instanceID,
        RequestOptions|array|null $requestOptions = null,
    ): AgentGatewayCaCertificateResponse;
}
