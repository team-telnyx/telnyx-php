<?php

declare(strict_types=1);

namespace Telnyx\Services\Messaging10dlc\Brand;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Conversion\ListOf;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingImportsParams;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams\VettingStatus;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingOrderParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Messaging10dlc\Brand\ExternalVettingRawContract;

/**
 * Brand operations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ExternalVettingRawService implements ExternalVettingRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get list of external vetting records for a given brand. Only ACTIVE records are returned unless `vettingStatus` is set.
     *
     * @param string $brandID unique identifier of the brand
     * @param array{
     *   vettingStatus?: list<VettingStatus|value-of<VettingStatus>>
     * }|ExternalVettingListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<ExternalVetting>>
     *
     * @throws APIException
     */
    public function list(
        string $brandID,
        array|ExternalVettingListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExternalVettingListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['10dlc/brand/%1$s/externalVetting', $brandID],
            query: $parsed,
            options: $options,
            convert: new ListOf(ExternalVetting::class),
        );
    }

    /**
     * @api
     *
     * This operation can be used to import an external vetting record from a TCR-approved
     * vetting provider. If the vetting provider confirms validity of the record, it will be
     * saved with the brand and will be considered for future campaign qualification.
     *
     * @param string $brandID unique identifier of the brand
     * @param array{
     *   evpID: string, vettingID: string, vettingToken?: string
     * }|ExternalVettingImportsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExternalVetting10dlc>
     *
     * @throws APIException
     */
    public function imports(
        string $brandID,
        array|ExternalVettingImportsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExternalVettingImportsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['10dlc/brand/%1$s/externalVetting', $brandID],
            body: (object) $parsed,
            options: $options,
            convert: ExternalVetting10dlc::class,
        );
    }

    /**
     * @api
     *
     * Order new external vetting for a brand.
     *
     * Duplicate orders for the same `evpId` and `vettingClass` return `400` with code `10012` if a successful vetting exists within the last 180 days, or one is currently being processed. Failed vettings can be retried immediately.
     *
     * @param string $brandID unique identifier of the brand
     * @param array{
     *   evpID: string, vettingClass: string
     * }|ExternalVettingOrderParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExternalVetting10dlc>
     *
     * @throws APIException
     */
    public function order(
        string $brandID,
        array|ExternalVettingOrderParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ExternalVettingOrderParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['10dlc/brand/%1$s/externalVetting', $brandID],
            body: (object) $parsed,
            options: $options,
            convert: ExternalVetting10dlc::class,
        );
    }
}
