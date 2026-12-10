<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\CredentialConnections\AnchorsiteOverride;
use Telnyx\CredentialConnections\DtmfType;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\TexmlApplicationsContract;
use Telnyx\TexmlApplications\TexmlApplication;
use Telnyx\TexmlApplications\TexmlApplicationCreateParams\Inbound;
use Telnyx\TexmlApplications\TexmlApplicationCreateParams\Outbound;
use Telnyx\TexmlApplications\TexmlApplicationCreateParams\StatusCallbackMethod;
use Telnyx\TexmlApplications\TexmlApplicationCreateParams\VoiceMethod;
use Telnyx\TexmlApplications\TexmlApplicationDeleteResponse;
use Telnyx\TexmlApplications\TexmlApplicationGetResponse;
use Telnyx\TexmlApplications\TexmlApplicationListParams\Filter;
use Telnyx\TexmlApplications\TexmlApplicationListParams\Sort;
use Telnyx\TexmlApplications\TexmlApplicationNewResponse;
use Telnyx\TexmlApplications\TexmlApplicationUpdateResponse;

/**
 * TeXML Applications operations.
 *
 * @phpstan-import-type InboundShape from \Telnyx\TexmlApplications\TexmlApplicationCreateParams\Inbound
 * @phpstan-import-type OutboundShape from \Telnyx\TexmlApplications\TexmlApplicationCreateParams\Outbound
 * @phpstan-import-type InboundShape from \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Inbound as InboundShape1
 * @phpstan-import-type OutboundShape from \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Outbound as OutboundShape1
 * @phpstan-import-type FilterShape from \Telnyx\TexmlApplications\TexmlApplicationListParams\Filter
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TexmlApplicationsService implements TexmlApplicationsContract
{
    /**
     * @api
     */
    public TexmlApplicationsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TexmlApplicationsRawService($client);
    }

    /**
     * @api
     *
     * Creates a TeXML application, which defines the voice URLs and settings used to serve TeXML instructions for calls, and returns the created application.
     *
     * @param string $friendlyName a user-assigned name to help manage the application
     * @param string $voiceURL URL to which Telnyx will deliver your XML Translator webhooks
     * @param bool $active specifies whether the connection can be used
     * @param AnchorsiteOverride|value-of<AnchorsiteOverride> $anchorsiteOverride `Latency` directs Telnyx to route media through the site with the lowest round-trip time to the user's connection. Telnyx calculates this time using ICMP ping messages. This can be disabled by specifying a site to handle all media.
     * @param bool $callCostInWebhooks specifies if call cost webhooks should be sent for this TeXML Application
     * @param DtmfType|value-of<DtmfType> $dtmfType Sets the type of DTMF digits sent from Telnyx to this Connection. Note that DTMF digits sent to Telnyx will be accepted in all formats.
     * @param bool $firstCommandTimeout specifies whether calls to phone numbers associated with this connection should hangup after timing out
     * @param int $firstCommandTimeoutSecs specifies how many seconds to wait before timing out a dial command
     * @param Inbound|InboundShape $inbound
     * @param Outbound|OutboundShape $outbound
     * @param string $statusCallback URL for Telnyx to send requests to containing information about call progress events. This URL has no dedicated fallback parameter. If delivery fails, Telnyx uses `voice_fallback_url`, the fallback URL shared with TeXML instruction requests.
     * @param StatusCallbackMethod|value-of<StatusCallbackMethod> $statusCallbackMethod HTTP request method Telnyx should use when requesting the status_callback URL
     * @param list<string> $tags tags associated with the Texml Application
     * @param string $voiceFallbackURL Fallback URL for the TeXML Application. Telnyx delivers XML Translator webhooks to this URL when `voice_url` returns an error response. Call progress event callbacks share this fallback: Telnyx also uses this URL when delivery to `status_callback` fails. `status_callback` has no separate fallback parameter, so independent failover destinations for TeXML instructions and call progress callbacks are not available. The endpoint at this URL must handle both request types.
     * @param VoiceMethod|value-of<VoiceMethod> $voiceMethod HTTP request method Telnyx will use to interact with your XML Translator webhooks. Either 'get' or 'post'.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $friendlyName,
        string $voiceURL,
        bool $active = true,
        AnchorsiteOverride|string $anchorsiteOverride = 'Latency',
        bool $callCostInWebhooks = false,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $firstCommandTimeout = false,
        int $firstCommandTimeoutSecs = 30,
        Inbound|array|null $inbound = null,
        Outbound|array|null $outbound = null,
        ?string $statusCallback = null,
        StatusCallbackMethod|string $statusCallbackMethod = 'post',
        ?array $tags = null,
        ?string $voiceFallbackURL = null,
        VoiceMethod|string $voiceMethod = 'post',
        RequestOptions|array|null $requestOptions = null,
    ): TexmlApplicationNewResponse {
        $params = array_filter(
            [
                'friendlyName' => $friendlyName,
                'voiceURL' => $voiceURL,
                'active' => $active,
                'anchorsiteOverride' => $anchorsiteOverride,
                'callCostInWebhooks' => $callCostInWebhooks,
                'dtmfType' => $dtmfType,
                'firstCommandTimeout' => $firstCommandTimeout,
                'firstCommandTimeoutSecs' => $firstCommandTimeoutSecs,
                'inbound' => $inbound ?? Omitted::VALUE,
                'outbound' => $outbound ?? Omitted::VALUE,
                'statusCallback' => $statusCallback ?? Omitted::VALUE,
                'statusCallbackMethod' => $statusCallbackMethod,
                'tags' => $tags ?? Omitted::VALUE,
                'voiceFallbackURL' => $voiceFallbackURL ?? Omitted::VALUE,
                'voiceMethod' => $voiceMethod,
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
     * Retrieves the details of an existing TeXML Application.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): TexmlApplicationGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates settings of an existing TeXML Application.
     *
     * @param string $id identifies the resource
     * @param string $friendlyName a user-assigned name to help manage the application
     * @param string $voiceURL URL to which Telnyx will deliver your XML Translator webhooks
     * @param bool $active specifies whether the connection can be used
     * @param AnchorsiteOverride|value-of<AnchorsiteOverride> $anchorsiteOverride `Latency` directs Telnyx to route media through the site with the lowest round-trip time to the user's connection. Telnyx calculates this time using ICMP ping messages. This can be disabled by specifying a site to handle all media.
     * @param bool $callCostInWebhooks specifies if call cost webhooks should be sent for this TeXML Application
     * @param DtmfType|value-of<DtmfType> $dtmfType Sets the type of DTMF digits sent from Telnyx to this Connection. Note that DTMF digits sent to Telnyx will be accepted in all formats.
     * @param bool $firstCommandTimeout specifies whether calls to phone numbers associated with this connection should hangup after timing out
     * @param int $firstCommandTimeoutSecs specifies how many seconds to wait before timing out a dial command
     * @param \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Inbound|InboundShape1 $inbound
     * @param \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Outbound|OutboundShape1 $outbound
     * @param string $statusCallback URL for Telnyx to send requests to containing information about call progress events. This URL has no dedicated fallback parameter. If delivery fails, Telnyx uses `voice_fallback_url`, the fallback URL shared with TeXML instruction requests.
     * @param \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\StatusCallbackMethod|value-of<\Telnyx\TexmlApplications\TexmlApplicationUpdateParams\StatusCallbackMethod> $statusCallbackMethod HTTP request method Telnyx should use when requesting the status_callback URL
     * @param list<string> $tags tags associated with the Texml Application
     * @param string $voiceFallbackURL Fallback URL for the TeXML Application. Telnyx delivers XML Translator webhooks to this URL when `voice_url` returns an error response. Call progress event callbacks share this fallback: Telnyx also uses this URL when delivery to `status_callback` fails. `status_callback` has no separate fallback parameter, so independent failover destinations for TeXML instructions and call progress callbacks are not available. The endpoint at this URL must handle both request types.
     * @param \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\VoiceMethod|value-of<\Telnyx\TexmlApplications\TexmlApplicationUpdateParams\VoiceMethod> $voiceMethod HTTP request method Telnyx will use to interact with your XML Translator webhooks. Either 'get' or 'post'.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $friendlyName,
        string $voiceURL,
        bool $active = true,
        AnchorsiteOverride|string $anchorsiteOverride = 'Latency',
        bool $callCostInWebhooks = false,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $firstCommandTimeout = false,
        int $firstCommandTimeoutSecs = 30,
        \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Inbound|array|null $inbound = null,
        \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\Outbound|array|null $outbound = null,
        ?string $statusCallback = null,
        \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\StatusCallbackMethod|string $statusCallbackMethod = 'post',
        ?array $tags = null,
        ?string $voiceFallbackURL = null,
        \Telnyx\TexmlApplications\TexmlApplicationUpdateParams\VoiceMethod|string $voiceMethod = 'post',
        RequestOptions|array|null $requestOptions = null,
    ): TexmlApplicationUpdateResponse {
        $params = array_filter(
            [
                'friendlyName' => $friendlyName,
                'voiceURL' => $voiceURL,
                'active' => $active,
                'anchorsiteOverride' => $anchorsiteOverride,
                'callCostInWebhooks' => $callCostInWebhooks,
                'dtmfType' => $dtmfType,
                'firstCommandTimeout' => $firstCommandTimeout,
                'firstCommandTimeoutSecs' => $firstCommandTimeoutSecs,
                'inbound' => $inbound ?? Omitted::VALUE,
                'outbound' => $outbound ?? Omitted::VALUE,
                'statusCallback' => $statusCallback ?? Omitted::VALUE,
                'statusCallbackMethod' => $statusCallbackMethod,
                'tags' => $tags ?? Omitted::VALUE,
                'voiceFallbackURL' => $voiceFallbackURL ?? Omitted::VALUE,
                'voiceMethod' => $voiceMethod,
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
     * Returns a list of your TeXML Applications.
     *
     * @param Filter|FilterShape $filter Consolidated filter parameter (deepObject style). Originally: filter[outbound_voice_profile_id], filter[friendly_name]
     * @param Sort|value-of<Sort> $sort Specifies the sort order for results. By default sorting direction is ascending. To have the results sorted in descending order add the <code> -</code> prefix.<br/><br/>
     * That is: <ul>
     *   <li>
     *     <code>friendly_name</code>: sorts the result by the
     *     <code>friendly_name</code> field in ascending order.
     *   </li>
     *
     *   <li>
     *     <code>-friendly_name</code>: sorts the result by the
     *     <code>friendly_name</code> field in descending order.
     *   </li>
     * </ul> <br/> If not given, results are sorted by <code>created_at</code> in descending order.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<TexmlApplication>
     *
     * @throws APIException
     */
    public function list(
        Filter|array|null $filter = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        Sort|string $sort = 'created_at',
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
     * Permanently deletes the specified TeXML application from your account.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): TexmlApplicationDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
