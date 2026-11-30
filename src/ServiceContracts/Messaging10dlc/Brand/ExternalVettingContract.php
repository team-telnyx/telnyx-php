<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Messaging10dlc\Brand;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams\VettingStatus;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ExternalVettingContract
{
    /**
     * @api
     *
     * @param string $brandID unique identifier of the brand
     * @param list<VettingStatus|value-of<VettingStatus>> $vettingStatus Filter vetting records by status. Repeat the parameter to include multiple statuses, for example `?vettingStatus=ACTIVE&vettingStatus=EXPIRED`.
     * @param RequestOpts|null $requestOptions
     *
     * @return list<ExternalVetting>
     *
     * @throws APIException
     */
    public function list(
        string $brandID,
        array $vettingStatus = ['ACTIVE'],
        RequestOptions|array|null $requestOptions = null,
    ): array;

    /**
     * @api
     *
     * @param string $brandID unique identifier of the brand
     * @param string $evpID external vetting provider ID for the brand
     * @param string $vettingID Unique ID that identifies a vetting transaction performed by a vetting provider. This ID is provided by the vetting provider at time of vetting.
     * @param string $vettingToken required by some providers for vetting record confirmation
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function imports(
        string $brandID,
        string $evpID,
        string $vettingID,
        ?string $vettingToken = null,
        RequestOptions|array|null $requestOptions = null,
    ): ExternalVetting10dlc;

    /**
     * @api
     *
     * @param string $brandID unique identifier of the brand
     * @param string $evpID external vetting provider ID for the brand
     * @param string $vettingClass identifies the vetting classification
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function order(
        string $brandID,
        string $evpID,
        string $vettingClass,
        RequestOptions|array|null $requestOptions = null,
    ): ExternalVetting10dlc;
}
