<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\OutboundVoiceProfiles\OutboundCallRecording;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfile;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileCreateParams\CallingWindow;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileDeleteResponse;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileGetResponse;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileListParams\Filter;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileListParams\Sort;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileNewResponse;
use Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileUpdateResponse;
use Telnyx\OutboundVoiceProfiles\ServicePlan;
use Telnyx\OutboundVoiceProfiles\TrafficType;
use Telnyx\OutboundVoiceProfiles\UsagePaymentMethod;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\OutboundVoiceProfilesContract;

/**
 * Outbound voice profiles operations.
 *
 * @phpstan-import-type CallingWindowShape from \Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileCreateParams\CallingWindow
 * @phpstan-import-type CallingWindowShape from \Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileUpdateParams\CallingWindow as CallingWindowShape1
 * @phpstan-import-type FilterShape from \Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileListParams\Filter
 * @phpstan-import-type OutboundCallRecordingShape from \Telnyx\OutboundVoiceProfiles\OutboundCallRecording
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class OutboundVoiceProfilesService implements OutboundVoiceProfilesContract
{
    /**
     * @api
     */
    public OutboundVoiceProfilesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new OutboundVoiceProfilesRawService($client);
    }

    /**
     * @api
     *
     * Creates a new outbound voice profile defining calling permissions, destinations, and limits for outbound calls, and returns the created profile.
     *
     * @param string $name a user-supplied name to help with organization
     * @param string|Omitted|null $billingGroupID The ID of the billing group associated with the outbound proflile. Defaults to null (for no group assigned).
     * @param OutboundCallRecording|OutboundCallRecordingShape $callRecording
     * @param CallingWindow|CallingWindowShape $callingWindow Specifies the time window and call limits for calls made using this outbound voice profile. Note that all times are UTC in 24-hour clock time.
     * @param int|Omitted|null $concurrentCallLimit Must be no more than your global concurrent call limit. Null means no limit.
     * @param string $dailySpendLimit the maximum amount of usage charges, in USD, you want Telnyx to allow on this outbound voice profile in a day before disallowing new calls
     * @param bool $dailySpendLimitEnabled Specifies whether to enforce the daily_spend_limit on this outbound voice profile. Supported emergency calls can still be placed after the daily spend limit has been reached.
     * @param bool $enabled Specifies whether the outbound voice profile can be used. Disabled profiles will result in outbound calls being blocked for the associated Connections.
     * @param float $maxDestinationRate Maximum rate (price per minute) for a Destination to be allowed when making outbound calls. Supported emergency calls are exempt from this restriction.
     * @param ServicePlan|value-of<ServicePlan> $servicePlan indicates the coverage of the termination regions
     * @param list<string> $tags
     * @param TrafficType|value-of<TrafficType> $trafficType specifies the type of traffic allowed in this profile
     * @param UsagePaymentMethod|value-of<UsagePaymentMethod> $usagePaymentMethod setting for how costs for outbound profile are calculated
     * @param list<string> $whitelistedDestinations The list of destinations you want to be able to call using this outbound voice profile formatted in alpha2. Supported emergency calls are exempt from this restriction.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string|Omitted|null $billingGroupID = Omitted::VALUE,
        OutboundCallRecording|array|null $callRecording = null,
        CallingWindow|array|null $callingWindow = null,
        int|Omitted|null $concurrentCallLimit = Omitted::VALUE,
        ?string $dailySpendLimit = null,
        bool $dailySpendLimitEnabled = false,
        bool $enabled = true,
        ?float $maxDestinationRate = null,
        ServicePlan|string $servicePlan = 'global',
        ?array $tags = null,
        TrafficType|string $trafficType = 'conversational',
        UsagePaymentMethod|string $usagePaymentMethod = 'rate-deck',
        array $whitelistedDestinations = ['US', 'CA'],
        RequestOptions|array|null $requestOptions = null,
    ): OutboundVoiceProfileNewResponse {
        $params = array_filter(
            [
                'name' => $name,
                'billingGroupID' => $billingGroupID,
                'callRecording' => $callRecording ?? Omitted::VALUE,
                'callingWindow' => $callingWindow ?? Omitted::VALUE,
                'concurrentCallLimit' => $concurrentCallLimit,
                'dailySpendLimit' => $dailySpendLimit ?? Omitted::VALUE,
                'dailySpendLimitEnabled' => $dailySpendLimitEnabled,
                'enabled' => $enabled,
                'maxDestinationRate' => $maxDestinationRate ?? Omitted::VALUE,
                'servicePlan' => $servicePlan,
                'tags' => $tags ?? Omitted::VALUE,
                'trafficType' => $trafficType,
                'usagePaymentMethod' => $usagePaymentMethod,
                'whitelistedDestinations' => $whitelistedDestinations,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieves the details of an existing outbound voice profile.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): OutboundVoiceProfileGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates an existing outbound voice profile.
     *
     * @param string $id identifies the resource
     * @param string $name a user-supplied name to help with organization
     * @param string|Omitted|null $billingGroupID The ID of the billing group associated with the outbound proflile. Defaults to null (for no group assigned).
     * @param OutboundCallRecording|OutboundCallRecordingShape $callRecording
     * @param \Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileUpdateParams\CallingWindow|CallingWindowShape1 $callingWindow specifies the time window and call limits for calls made using this outbound voice profile
     * @param int|Omitted|null $concurrentCallLimit Must be no more than your global concurrent call limit. Null means no limit.
     * @param string $dailySpendLimit the maximum amount of usage charges, in USD, you want Telnyx to allow on this outbound voice profile in a day before disallowing new calls
     * @param bool $dailySpendLimitEnabled Specifies whether to enforce the daily_spend_limit on this outbound voice profile. Supported emergency calls can still be placed after the daily spend limit has been reached.
     * @param bool $enabled Specifies whether the outbound voice profile can be used. Disabled profiles will result in outbound calls being blocked for the associated Connections.
     * @param float $maxDestinationRate Maximum rate (price per minute) for a Destination to be allowed when making outbound calls. Supported emergency calls are exempt from this restriction.
     * @param ServicePlan|value-of<ServicePlan> $servicePlan indicates the coverage of the termination regions
     * @param list<string> $tags
     * @param TrafficType|value-of<TrafficType> $trafficType specifies the type of traffic allowed in this profile
     * @param UsagePaymentMethod|value-of<UsagePaymentMethod> $usagePaymentMethod setting for how costs for outbound profile are calculated
     * @param list<string> $whitelistedDestinations The list of destinations you want to be able to call using this outbound voice profile formatted in alpha2. Supported emergency calls are exempt from this restriction.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $name,
        string|Omitted|null $billingGroupID = Omitted::VALUE,
        OutboundCallRecording|array|null $callRecording = null,
        \Telnyx\OutboundVoiceProfiles\OutboundVoiceProfileUpdateParams\CallingWindow|array|null $callingWindow = null,
        int|Omitted|null $concurrentCallLimit = Omitted::VALUE,
        ?string $dailySpendLimit = null,
        bool $dailySpendLimitEnabled = false,
        bool $enabled = true,
        ?float $maxDestinationRate = null,
        ServicePlan|string $servicePlan = 'global',
        ?array $tags = null,
        TrafficType|string $trafficType = 'conversational',
        UsagePaymentMethod|string $usagePaymentMethod = 'rate-deck',
        array $whitelistedDestinations = ['US', 'CA'],
        RequestOptions|array|null $requestOptions = null,
    ): OutboundVoiceProfileUpdateResponse {
        $params = array_filter(
            [
                'name' => $name,
                'billingGroupID' => $billingGroupID,
                'callRecording' => $callRecording ?? Omitted::VALUE,
                'callingWindow' => $callingWindow ?? Omitted::VALUE,
                'concurrentCallLimit' => $concurrentCallLimit,
                'dailySpendLimit' => $dailySpendLimit ?? Omitted::VALUE,
                'dailySpendLimitEnabled' => $dailySpendLimitEnabled,
                'enabled' => $enabled,
                'maxDestinationRate' => $maxDestinationRate ?? Omitted::VALUE,
                'servicePlan' => $servicePlan,
                'tags' => $tags ?? Omitted::VALUE,
                'trafficType' => $trafficType,
                'usagePaymentMethod' => $usagePaymentMethod,
                'whitelistedDestinations' => $whitelistedDestinations,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get all outbound voice profiles belonging to the user that match the given filters.
     *
     * @param Filter|FilterShape $filter Consolidated filter parameter (deepObject style). Originally: filter[name][contains]
     * @param Sort|value-of<Sort> $sort Specifies the sort order for results. By default sorting direction is ascending. To have the results sorted in descending order add the <code>-</code> prefix.<br/><br/>
     * That is: <ul>
     *   <li>
     *     <code>name</code>: sorts the result by the
     *     <code>name</code> field in ascending order.
     *   </li>
     *
     *   <li>
     *     <code>-name</code>: sorts the result by the
     *     <code>name</code> field in descending order.
     *   </li>
     * </ul> <br/>
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<OutboundVoiceProfile>
     *
     * @throws APIException
     */
    public function list(
        Filter|array|null $filter = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        Sort|string $sort = '-created_at',
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filter' => $filter ?? Omitted::VALUE,
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
                'sort' => $sort,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes an existing outbound voice profile.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): OutboundVoiceProfileDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
