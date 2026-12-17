<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\ConnectionJitterBuffer;
use Telnyx\ConnectionNoiseSuppressionDetails;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\CredentialConnections\AnchorsiteOverride;
use Telnyx\CredentialConnections\ConnectionNoiseSuppression;
use Telnyx\CredentialConnections\ConnectionRtcpSettings;
use Telnyx\CredentialConnections\DtmfType;
use Telnyx\CredentialConnections\EncryptedMedia;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\UacConnectionsContract;
use Telnyx\Services\UacConnections\ActionsService;
use Telnyx\UacConnections\UacConnection;
use Telnyx\UacConnections\UacConnectionCreateParams\SipUriCallingPreference;
use Telnyx\UacConnections\UacConnectionCreateParams\WebhookAPIVersion;
use Telnyx\UacConnections\UacConnectionDeleteResponse;
use Telnyx\UacConnections\UacConnectionGetResponse;
use Telnyx\UacConnections\UacConnectionListParams\Filter;
use Telnyx\UacConnections\UacConnectionListParams\Sort;
use Telnyx\UacConnections\UacConnectionNewResponse;
use Telnyx\UacConnections\UacConnectionUpdateResponse;
use Telnyx\UacConnections\UacExternalSettings;
use Telnyx\UacConnections\UacInboundRequest;
use Telnyx\UacConnections\UacInternalSettings;
use Telnyx\UacConnections\UacOutbound;

/**
 * UAC connection operations.
 *
 * @phpstan-import-type FilterShape from \Telnyx\UacConnections\UacConnectionListParams\Filter
 * @phpstan-import-type UacExternalSettingsShape from \Telnyx\UacConnections\UacExternalSettings
 * @phpstan-import-type UacInboundRequestShape from \Telnyx\UacConnections\UacInboundRequest
 * @phpstan-import-type UacInternalSettingsShape from \Telnyx\UacConnections\UacInternalSettings
 * @phpstan-import-type ConnectionJitterBufferShape from \Telnyx\ConnectionJitterBuffer
 * @phpstan-import-type ConnectionNoiseSuppressionDetailsShape from \Telnyx\ConnectionNoiseSuppressionDetails
 * @phpstan-import-type UacOutboundShape from \Telnyx\UacConnections\UacOutbound
 * @phpstan-import-type ConnectionRtcpSettingsShape from \Telnyx\CredentialConnections\ConnectionRtcpSettings
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class UacConnectionsService implements UacConnectionsContract
{
    /**
     * @api
     */
    public UacConnectionsRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UacConnectionsRawService($client);
        $this->actions = new ActionsService($client);
    }

    /**
     * @api
     *
     * Creates a UAC connection. A UAC (User Agent Client) Connection registers Telnyx to your PBX — the opposite of a standard SIP trunk, where the PBX registers to Telnyx. Use UAC when your PBX doesn’t support outbound SIP registration or you need Telnyx to maintain the registration.
     *
     * @param string $connectionName a user-assigned name to help manage the connection
     * @param bool $active Defaults to true
     * @param AnchorsiteOverride|value-of<AnchorsiteOverride> $anchorsiteOverride `Latency` directs Telnyx to route media through the site with the lowest round-trip time to the user's connection. Telnyx calculates this time using ICMP ping messages. This can be disabled by specifying a site to handle all media.
     * @param string|Omitted|null $androidPushCredentialID The uuid of the push credential for Android
     * @param bool $bridgeGenerateComfortNoiseOnCn Stores the connection preference for generating silent RTP toward the opposite call leg when comfort-noise packets (CN, payload type 13) are received during hold. Optional; defaults to false when omitted on creation. Only JSON true and false are accepted; null and non-boolean values are rejected. This preference is independent of default_on_hold_comfort_noise_enabled and does not modify that setting. This API provisions the preference; call-processing behavior is implemented separately.
     * @param bool $callCostInWebhooks specifies if call cost webhooks should be sent for this connection
     * @param bool $confirmBlindTransfer Whether confirmed blind-transfer handling is requested for this SIP connection. Optional. Defaults to false when omitted on creation. Only JSON true and false are accepted. Null and non-boolean values return HTTP 422. Call handling depends on runtime support.
     * @param bool $defaultOnHoldComfortNoiseEnabled When enabled, Telnyx will generate comfort noise when you place the call on hold. If disabled, you will need to generate comfort noise or on hold music to avoid RTP timeout.
     * @param DtmfType|value-of<DtmfType> $dtmfType Sets the type of DTMF digits sent from Telnyx to this Connection. Note that DTMF digits sent to Telnyx will be accepted in all formats.
     * @param bool $encodeContactHeaderEnabled encode the SIP contact header sent by Telnyx to avoid issues for NAT or ALG scenarios
     * @param Omitted|EncryptedMedia|value-of<EncryptedMedia>|null $encryptedMedia Enable use of SRTP for encryption. Can only be set when the SIP signaling transport protocol is TLS.
     * @param UacExternalSettings|UacExternalSettingsShape $externalUacSettings external SIP peer settings used by Telnyx when registering to your PBX and routing outbound calls
     * @param UacInboundRequest|UacInboundRequestShape $inbound Inbound settings that can be supplied when creating or updating a UAC connection. The SIP subdomain fields returned in UAC connection responses are generated by Telnyx and are not accepted as request parameters.
     * @param UacInternalSettings|UacInternalSettingsShape $internalUacSettings internal Telnyx-side settings for a UAC connection
     * @param string|Omitted|null $iosPushCredentialID The uuid of the push credential for Ios
     * @param ConnectionJitterBuffer|ConnectionJitterBufferShape $jitterBuffer Configuration options for Jitter Buffer. Enables Jitter Buffer for RTP streams of SIP Trunking calls. The feature is off unless enabled. You may define min and max values in msec for customized buffering behaviors. Larger values add latency but tolerate more jitter, while smaller values reduce latency but are more sensitive to jitter and reordering.
     * @param ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression> $noiseSuppression Controls when noise suppression is applied to calls. When set to 'inbound', noise suppression is applied to incoming audio. When set to 'outbound', it's applied to outgoing audio. When set to 'both', it's applied in both directions. When set to 'disabled', noise suppression is turned off.
     * @param ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape $noiseSuppressionDetails Configuration options for noise suppression. These settings are stored regardless of the noise_suppression value, but only take effect when noise_suppression is not 'disabled'. If you disable noise suppression and later re-enable it, the previously configured settings will be used.
     * @param bool $onnetT38PassthroughEnabled Enable on-net T38 if you prefer the sender and receiver negotiating T38 directly if both are on the Telnyx network. If this is disabled, Telnyx will be able to use T38 on just one leg of the call depending on each leg's settings.
     * @param UacOutbound|UacOutboundShape $outbound
     * @param string $password The password to be used as part of the credentials. Must be 8 to 128 characters long.
     * @param ConnectionRtcpSettings|ConnectionRtcpSettingsShape $rtcpSettings
     * @param SipUriCallingPreference|value-of<SipUriCallingPreference> $sipUriCallingPreference This feature enables inbound SIP URI calls to your Credential Auth Connection. If enabled for all (unrestricted) then anyone who calls the SIP URI <your-username>@telnyx.com will be connected to your Connection. You can also choose to allow only calls that are originated on any Connections under your account (internal).
     * @param list<string> $tags tags associated with the connection
     * @param string $userName The user name to be used as part of the credentials. Must be 4-32 characters long and alphanumeric values only (no spaces or special characters).
     * @param WebhookAPIVersion|value-of<WebhookAPIVersion> $webhookAPIVersion Determines which webhook format will be used, Telnyx API v1, v2 or texml. Note - texml can only be set when the outbound object parameter call_parking_enabled is included and set to true.
     * @param string|Omitted|null $webhookEventFailoverURL The failover URL where webhooks related to this connection will be sent if sending to the primary URL fails. Must include a scheme, such as 'https'.
     * @param string $webhookEventURL The URL where webhooks related to this connection will be sent. Must include a scheme, such as 'https'.
     * @param int|Omitted|null $webhookTimeoutSecs specifies how many seconds to wait before timing out a webhook
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $connectionName,
        ?bool $active = null,
        AnchorsiteOverride|string $anchorsiteOverride = 'Latency',
        string|Omitted|null $androidPushCredentialID = Omitted::VALUE,
        bool $bridgeGenerateComfortNoiseOnCn = false,
        bool $callCostInWebhooks = false,
        bool $confirmBlindTransfer = false,
        bool $defaultOnHoldComfortNoiseEnabled = false,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $encodeContactHeaderEnabled = false,
        Omitted|EncryptedMedia|string|null $encryptedMedia = Omitted::VALUE,
        UacExternalSettings|array|null $externalUacSettings = null,
        UacInboundRequest|array|null $inbound = null,
        UacInternalSettings|array|null $internalUacSettings = null,
        string|Omitted|null $iosPushCredentialID = Omitted::VALUE,
        ConnectionJitterBuffer|array|null $jitterBuffer = null,
        ConnectionNoiseSuppression|string|null $noiseSuppression = null,
        ConnectionNoiseSuppressionDetails|array|null $noiseSuppressionDetails = null,
        bool $onnetT38PassthroughEnabled = false,
        UacOutbound|array|null $outbound = null,
        ?string $password = null,
        ConnectionRtcpSettings|array|null $rtcpSettings = null,
        SipUriCallingPreference|string|null $sipUriCallingPreference = null,
        ?array $tags = null,
        ?string $userName = null,
        WebhookAPIVersion|string $webhookAPIVersion = '1',
        string|Omitted|null $webhookEventFailoverURL = Omitted::VALUE,
        ?string $webhookEventURL = null,
        int|Omitted|null $webhookTimeoutSecs = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): UacConnectionNewResponse {
        $params = array_filter(
            [
                'connectionName' => $connectionName,
                'active' => $active ?? Omitted::VALUE,
                'anchorsiteOverride' => $anchorsiteOverride,
                'androidPushCredentialID' => $androidPushCredentialID,
                'bridgeGenerateComfortNoiseOnCn' => $bridgeGenerateComfortNoiseOnCn,
                'callCostInWebhooks' => $callCostInWebhooks,
                'confirmBlindTransfer' => $confirmBlindTransfer,
                'defaultOnHoldComfortNoiseEnabled' => $defaultOnHoldComfortNoiseEnabled,
                'dtmfType' => $dtmfType,
                'encodeContactHeaderEnabled' => $encodeContactHeaderEnabled,
                'encryptedMedia' => $encryptedMedia,
                'externalUacSettings' => $externalUacSettings ?? Omitted::VALUE,
                'inbound' => $inbound ?? Omitted::VALUE,
                'internalUacSettings' => $internalUacSettings ?? Omitted::VALUE,
                'iosPushCredentialID' => $iosPushCredentialID,
                'jitterBuffer' => $jitterBuffer ?? Omitted::VALUE,
                'noiseSuppression' => $noiseSuppression ?? Omitted::VALUE,
                'noiseSuppressionDetails' => $noiseSuppressionDetails ?? Omitted::VALUE,
                'onnetT38PassthroughEnabled' => $onnetT38PassthroughEnabled,
                'outbound' => $outbound ?? Omitted::VALUE,
                'password' => $password ?? Omitted::VALUE,
                'rtcpSettings' => $rtcpSettings ?? Omitted::VALUE,
                'sipUriCallingPreference' => $sipUriCallingPreference ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
                'userName' => $userName ?? Omitted::VALUE,
                'webhookAPIVersion' => $webhookAPIVersion,
                'webhookEventFailoverURL' => $webhookEventFailoverURL,
                'webhookEventURL' => $webhookEventURL ?? Omitted::VALUE,
                'webhookTimeoutSecs' => $webhookTimeoutSecs,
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
     * Retrieves the details of an existing UAC connection.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UacConnectionGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates settings of an existing UAC connection.
     *
     * @param string $id identifies the resource
     * @param bool $active Defaults to true
     * @param AnchorsiteOverride|value-of<AnchorsiteOverride> $anchorsiteOverride `Latency` directs Telnyx to route media through the site with the lowest round-trip time to the user's connection. Telnyx calculates this time using ICMP ping messages. This can be disabled by specifying a site to handle all media.
     * @param string|Omitted|null $androidPushCredentialID The uuid of the push credential for Android
     * @param bool $bridgeGenerateComfortNoiseOnCn Stores the connection preference for generating silent RTP toward the opposite call leg when comfort-noise packets (CN, payload type 13) are received during hold. Optional; omitting this field preserves the saved value. Only JSON true and false are accepted; null and non-boolean values are rejected. This preference is independent of default_on_hold_comfort_noise_enabled and does not modify that setting. This API provisions the preference; call-processing behavior is implemented separately.
     * @param bool $callCostInWebhooks specifies if call cost webhooks should be sent for this connection
     * @param bool $confirmBlindTransfer Whether confirmed blind-transfer handling is requested for this SIP connection. Optional. Omit this field to keep the saved value, or send false to disable the preference. Only JSON true and false are accepted. Null and non-boolean values return HTTP 422. Call handling depends on runtime support.
     * @param string $connectionName a user-assigned name to help manage the connection
     * @param bool $defaultOnHoldComfortNoiseEnabled When enabled, Telnyx will generate comfort noise when you place the call on hold. If disabled, you will need to generate comfort noise or on hold music to avoid RTP timeout.
     * @param DtmfType|value-of<DtmfType> $dtmfType Sets the type of DTMF digits sent from Telnyx to this Connection. Note that DTMF digits sent to Telnyx will be accepted in all formats.
     * @param bool $encodeContactHeaderEnabled encode the SIP contact header sent by Telnyx to avoid issues for NAT or ALG scenarios
     * @param Omitted|EncryptedMedia|value-of<EncryptedMedia>|null $encryptedMedia Enable use of SRTP for encryption. Can only be set when the SIP signaling transport protocol is TLS.
     * @param UacExternalSettings|UacExternalSettingsShape $externalUacSettings external SIP peer settings used by Telnyx when registering to your PBX and routing outbound calls
     * @param UacInboundRequest|UacInboundRequestShape $inbound Inbound settings that can be supplied when creating or updating a UAC connection. The SIP subdomain fields returned in UAC connection responses are generated by Telnyx and are not accepted as request parameters.
     * @param UacInternalSettings|UacInternalSettingsShape $internalUacSettings internal Telnyx-side settings for a UAC connection
     * @param string|Omitted|null $iosPushCredentialID The uuid of the push credential for Ios
     * @param ConnectionJitterBuffer|ConnectionJitterBufferShape $jitterBuffer Configuration options for Jitter Buffer. Enables Jitter Buffer for RTP streams of SIP Trunking calls. The feature is off unless enabled. You may define min and max values in msec for customized buffering behaviors. Larger values add latency but tolerate more jitter, while smaller values reduce latency but are more sensitive to jitter and reordering.
     * @param ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression> $noiseSuppression Controls when noise suppression is applied to calls. When set to 'inbound', noise suppression is applied to incoming audio. When set to 'outbound', it's applied to outgoing audio. When set to 'both', it's applied in both directions. When set to 'disabled', noise suppression is turned off.
     * @param ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape $noiseSuppressionDetails Configuration options for noise suppression. These settings are stored regardless of the noise_suppression value, but only take effect when noise_suppression is not 'disabled'. If you disable noise suppression and later re-enable it, the previously configured settings will be used.
     * @param bool $onnetT38PassthroughEnabled Enable on-net T38 if you prefer the sender and receiver negotiating T38 directly if both are on the Telnyx network. If this is disabled, Telnyx will be able to use T38 on just one leg of the call depending on each leg's settings.
     * @param UacOutbound|UacOutboundShape $outbound
     * @param string $password The password to be used as part of the credentials. Must be 8 to 128 characters long.
     * @param ConnectionRtcpSettings|ConnectionRtcpSettingsShape $rtcpSettings
     * @param \Telnyx\UacConnections\UacConnectionUpdateParams\SipUriCallingPreference|value-of<\Telnyx\UacConnections\UacConnectionUpdateParams\SipUriCallingPreference> $sipUriCallingPreference This feature enables inbound SIP URI calls to your Credential Auth Connection. If enabled for all (unrestricted) then anyone who calls the SIP URI <your-username>@telnyx.com will be connected to your Connection. You can also choose to allow only calls that are originated on any Connections under your account (internal).
     * @param list<string> $tags tags associated with the connection
     * @param string $userName The user name to be used as part of the credentials. Must be 4-32 characters long and alphanumeric values only (no spaces or special characters).
     * @param \Telnyx\UacConnections\UacConnectionUpdateParams\WebhookAPIVersion|value-of<\Telnyx\UacConnections\UacConnectionUpdateParams\WebhookAPIVersion> $webhookAPIVersion determines which webhook format will be used, Telnyx API v1 or v2
     * @param string|Omitted|null $webhookEventFailoverURL The failover URL where webhooks related to this connection will be sent if sending to the primary URL fails. Must include a scheme, such as 'https'.
     * @param string $webhookEventURL The URL where webhooks related to this connection will be sent. Must include a scheme, such as 'https'.
     * @param int|Omitted|null $webhookTimeoutSecs specifies how many seconds to wait before timing out a webhook
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?bool $active = null,
        AnchorsiteOverride|string $anchorsiteOverride = 'Latency',
        string|Omitted|null $androidPushCredentialID = Omitted::VALUE,
        bool $bridgeGenerateComfortNoiseOnCn = false,
        bool $callCostInWebhooks = false,
        ?bool $confirmBlindTransfer = null,
        ?string $connectionName = null,
        bool $defaultOnHoldComfortNoiseEnabled = false,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $encodeContactHeaderEnabled = false,
        Omitted|EncryptedMedia|string|null $encryptedMedia = Omitted::VALUE,
        UacExternalSettings|array|null $externalUacSettings = null,
        UacInboundRequest|array|null $inbound = null,
        UacInternalSettings|array|null $internalUacSettings = null,
        string|Omitted|null $iosPushCredentialID = Omitted::VALUE,
        ConnectionJitterBuffer|array|null $jitterBuffer = null,
        ConnectionNoiseSuppression|string|null $noiseSuppression = null,
        ConnectionNoiseSuppressionDetails|array|null $noiseSuppressionDetails = null,
        bool $onnetT38PassthroughEnabled = false,
        UacOutbound|array|null $outbound = null,
        ?string $password = null,
        ConnectionRtcpSettings|array|null $rtcpSettings = null,
        \Telnyx\UacConnections\UacConnectionUpdateParams\SipUriCallingPreference|string|null $sipUriCallingPreference = null,
        ?array $tags = null,
        ?string $userName = null,
        \Telnyx\UacConnections\UacConnectionUpdateParams\WebhookAPIVersion|string $webhookAPIVersion = '1',
        string|Omitted|null $webhookEventFailoverURL = Omitted::VALUE,
        ?string $webhookEventURL = null,
        int|Omitted|null $webhookTimeoutSecs = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): UacConnectionUpdateResponse {
        $params = array_filter(
            [
                'active' => $active ?? Omitted::VALUE,
                'anchorsiteOverride' => $anchorsiteOverride,
                'androidPushCredentialID' => $androidPushCredentialID,
                'bridgeGenerateComfortNoiseOnCn' => $bridgeGenerateComfortNoiseOnCn,
                'callCostInWebhooks' => $callCostInWebhooks,
                'confirmBlindTransfer' => $confirmBlindTransfer ?? Omitted::VALUE,
                'connectionName' => $connectionName ?? Omitted::VALUE,
                'defaultOnHoldComfortNoiseEnabled' => $defaultOnHoldComfortNoiseEnabled,
                'dtmfType' => $dtmfType,
                'encodeContactHeaderEnabled' => $encodeContactHeaderEnabled,
                'encryptedMedia' => $encryptedMedia,
                'externalUacSettings' => $externalUacSettings ?? Omitted::VALUE,
                'inbound' => $inbound ?? Omitted::VALUE,
                'internalUacSettings' => $internalUacSettings ?? Omitted::VALUE,
                'iosPushCredentialID' => $iosPushCredentialID,
                'jitterBuffer' => $jitterBuffer ?? Omitted::VALUE,
                'noiseSuppression' => $noiseSuppression ?? Omitted::VALUE,
                'noiseSuppressionDetails' => $noiseSuppressionDetails ?? Omitted::VALUE,
                'onnetT38PassthroughEnabled' => $onnetT38PassthroughEnabled,
                'outbound' => $outbound ?? Omitted::VALUE,
                'password' => $password ?? Omitted::VALUE,
                'rtcpSettings' => $rtcpSettings ?? Omitted::VALUE,
                'sipUriCallingPreference' => $sipUriCallingPreference ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
                'userName' => $userName ?? Omitted::VALUE,
                'webhookAPIVersion' => $webhookAPIVersion,
                'webhookEventFailoverURL' => $webhookEventFailoverURL,
                'webhookEventURL' => $webhookEventURL ?? Omitted::VALUE,
                'webhookTimeoutSecs' => $webhookTimeoutSecs,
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
     * Returns a list of your UAC connections. A UAC (User Agent Client) Connection registers Telnyx to your PBX — the opposite of a standard SIP trunk, where the PBX registers to Telnyx. Use UAC when your PBX doesn’t support outbound SIP registration or you need Telnyx to maintain the registration.
     *
     * @param Filter|FilterShape $filter Consolidated filter parameter (deepObject style). Originally: filter[connection_name], filter[fqdn], filter[outbound_voice_profile_id], filter[outbound.outbound_voice_profile_id]
     * @param Sort|value-of<Sort> $sort Specifies the sort order for results. By default sorting direction is ascending. To have the results sorted in descending order add the <code> -</code> prefix.<br/><br/>
     * That is: <ul>
     *   <li>
     *     <code>connection_name</code>: sorts the result by the
     *     <code>connection_name</code> field in ascending order.
     *   </li>
     *
     *   <li>
     *     <code>-connection_name</code>: sorts the result by the
     *     <code>connection_name</code> field in descending order.
     *   </li>
     * </ul> <br/> If not given, results are sorted by <code>created_at</code> in descending order.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<UacConnection>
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
     * Permanently deletes the specified UAC connection from your account.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UacConnectionDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
