<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentGateways;

use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificate;
use Telnyx\AgentGateways\CaCertificates\AgentGatewayCaCertificateResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentGateways\CaCertificatesContract;

/**
 * Custom CA certificates an instance trusts for outbound HTTPS calls.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class CaCertificatesService implements CaCertificatesContract
{
    /**
     * @api
     */
    public CaCertificatesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CaCertificatesRawService($client);
    }

    /**
     * @api
     *
     * Adds a PEM-encoded CA certificate to the instance's trust store. One CA list applies to the whole instance (up to 10 certificates) and is trusted for every outbound HTTPS call the gateway makes. Adding a certificate restarts the gateway once and takes effect within about two minutes. Instances on a chart before `0.3.21` need an upgrade first.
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
    ): AgentGatewayCaCertificateResponse {
        $params = ['certificate' => $certificate, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($instanceID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one CA certificate trusted by the instance.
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
    ): AgentGatewayCaCertificateResponse {
        $params = ['instanceID' => $instanceID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($certificateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the custom CA certificates the instance trusts for outbound HTTPS calls, oldest first, one page at a time.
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
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($instanceID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes a CA certificate from the instance and returns it as it was. The gateway restarts once and stops trusting it within about two minutes.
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
    ): AgentGatewayCaCertificateResponse {
        $params = ['instanceID' => $instanceID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($certificateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
