<?php

declare(strict_types=1);

namespace Telnyx\Services\Messaging10dlc\Brand;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams\VettingStatus;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Messaging10dlc\Brand\ExternalVettingContract;

/**
 * Brand operations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ExternalVettingService implements ExternalVettingContract
{
    /**
     * @api
     */
    public ExternalVettingRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ExternalVettingRawService($client);
    }

    /**
     * @api
     *
     * Get list of external vetting records for a given brand. Only ACTIVE records are returned unless `vettingStatus` is set.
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
    ): array {
        $params = ['vettingStatus' => $vettingStatus];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($brandID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This operation can be used to import an external vetting record from a TCR-approved
     * vetting provider. If the vetting provider confirms validity of the record, it will be
     * saved with the brand and will be considered for future campaign qualification.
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
    ): ExternalVetting10dlc {
        $params = array_filter(
            [
                'evpID' => $evpID,
                'vettingID' => $vettingID,
                'vettingToken' => $vettingToken ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->imports($brandID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Order new external vetting for a brand.
     *
     * Duplicate orders for the same `evpId` and `vettingClass` return `400` with code `10012` if a successful vetting exists within the last 180 days, or one is currently being processed. Failed vettings can be retried immediately.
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
    ): ExternalVetting10dlc {
        $params = ['evpID' => $evpID, 'vettingClass' => $vettingClass];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->order($brandID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
