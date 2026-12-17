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
use Telnyx\IPConnections\InboundIP;
use Telnyx\IPConnections\IPConnection;
use Telnyx\IPConnections\IPConnectionCreateParams\Inbound;
use Telnyx\IPConnections\IPConnectionCreateParams\TransferCallerID;
use Telnyx\IPConnections\IPConnectionCreateParams\TransportProtocol;
use Telnyx\IPConnections\IPConnectionCreateParams\WebhookAPIVersion;
use Telnyx\IPConnections\IPConnectionDeleteResponse;
use Telnyx\IPConnections\IPConnectionGetResponse;
use Telnyx\IPConnections\IPConnectionListParams\Filter;
use Telnyx\IPConnections\IPConnectionListParams\Sort;
use Telnyx\IPConnections\IPConnectionNewResponse;
use Telnyx\IPConnections\IPConnectionUpdateResponse;
use Telnyx\IPConnections\OutboundIP;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\IPConnectionsContract;

/**
 * IP connection operations.
 *
 * @phpstan-import-type InboundShape from \Telnyx\IPConnections\IPConnectionCreateParams\Inbound
 * @phpstan-import-type InboundIPShape from \Telnyx\IPConnections\InboundIP
 * @phpstan-import-type FilterShape from \Telnyx\IPConnections\IPConnectionListParams\Filter
 * @phpstan-import-type ConnectionJitterBufferShape from \Telnyx\ConnectionJitterBuffer
 * @phpstan-import-type ConnectionNoiseSuppressionDetailsShape from \Telnyx\ConnectionNoiseSuppressionDetails
 * @phpstan-import-type OutboundIPShape from \Telnyx\IPConnections\OutboundIP
 * @phpstan-import-type ConnectionRtcpSettingsShape from \Telnyx\CredentialConnections\ConnectionRtcpSettings
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class IPConnectionsService implements IPConnectionsContract
{
    /**
     * @api
     */
    public IPConnectionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new IPConnectionsRawService($client);
    }

    /**
     * @api
     *
     * Creates a new IP-based SIP connection, which authenticates traffic by source IP address.
     *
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
     * @param Inbound|InboundShape $inbound
     * @param string|Omitted|null $iosPushCredentialID The uuid of the push credential for Ios
     * @param ConnectionJitterBuffer|ConnectionJitterBufferShape $jitterBuffer Configuration options for Jitter Buffer. Enables Jitter Buffer for RTP streams of SIP Trunking calls. The feature is off unless enabled. You may define min and max values in msec for customized buffering behaviors. Larger values add latency but tolerate more jitter, while smaller values reduce latency but are more sensitive to jitter and reordering.
     * @param ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression> $noiseSuppression Controls when noise suppression is applied to calls. When set to 'inbound', noise suppression is applied to incoming audio. When set to 'outbound', it's applied to outgoing audio. When set to 'both', it's applied in both directions. When set to 'disabled', noise suppression is turned off.
     * @param ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape $noiseSuppressionDetails Configuration options for noise suppression. These settings are stored regardless of the noise_suppression value, but only take effect when noise_suppression is not 'disabled'. If you disable noise suppression and later re-enable it, the previously configured settings will be used.
     * @param bool $onnetT38PassthroughEnabled Enable on-net T38 if you prefer the sender and receiver negotiating T38 directly if both are on the Telnyx network. If this is disabled, Telnyx will be able to use T38 on just one leg of the call depending on each leg's settings.
     * @param OutboundIP|OutboundIPShape $outbound
     * @param ConnectionRtcpSettings|ConnectionRtcpSettingsShape $rtcpSettings
     * @param list<string> $tags tags associated with the connection
     * @param TransferCallerID|value-of<TransferCallerID> $transferCallerID Selects the caller ID presented to the destination of a SIP REFER transfer: from-transferee uses the number of the party being transferred, from-transferor the number of the party initiating the transfer. Optional; defaults to from-transferee when omitted on creation. Only from-transferee and from-transferor are accepted; null and other values are rejected. This API provisions the preference; dialplan behavior is implemented separately.
     * @param TransportProtocol|value-of<TransportProtocol> $transportProtocol One of UDP, TLS, or TCP. Applies only to connections with IP authentication or FQDN authentication.
     * @param WebhookAPIVersion|value-of<WebhookAPIVersion> $webhookAPIVersion determines which webhook format will be used, Telnyx API v1 or v2
     * @param string|Omitted|null $webhookEventFailoverURL The failover URL where webhooks related to this connection will be sent if sending to the primary URL fails. Must include a scheme, such as 'https'.
     * @param string $webhookEventURL The URL where webhooks related to this connection will be sent. Must include a scheme, such as 'https'.
     * @param int|Omitted|null $webhookTimeoutSecs specifies how many seconds to wait before timing out a webhook
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        ?bool $active = null,
        AnchorsiteOverride|string $anchorsiteOverride = 'Latency',
        string|Omitted|null $androidPushCredentialID = Omitted::VALUE,
        bool $bridgeGenerateComfortNoiseOnCn = false,
        bool $callCostInWebhooks = false,
        bool $confirmBlindTransfer = false,
        ?string $connectionName = null,
        bool $defaultOnHoldComfortNoiseEnabled = true,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $encodeContactHeaderEnabled = false,
        Omitted|EncryptedMedia|string|null $encryptedMedia = Omitted::VALUE,
        Inbound|array|null $inbound = null,
        string|Omitted|null $iosPushCredentialID = Omitted::VALUE,
        ConnectionJitterBuffer|array|null $jitterBuffer = null,
        ConnectionNoiseSuppression|string|null $noiseSuppression = null,
        ConnectionNoiseSuppressionDetails|array|null $noiseSuppressionDetails = null,
        bool $onnetT38PassthroughEnabled = false,
        OutboundIP|array|null $outbound = null,
        ConnectionRtcpSettings|array|null $rtcpSettings = null,
        ?array $tags = null,
        TransferCallerID|string $transferCallerID = 'from-transferee',
        TransportProtocol|string $transportProtocol = 'UDP',
        WebhookAPIVersion|string $webhookAPIVersion = '1',
        string|Omitted|null $webhookEventFailoverURL = Omitted::VALUE,
        ?string $webhookEventURL = null,
        int|Omitted|null $webhookTimeoutSecs = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IPConnectionNewResponse {
        $params = array_filter(
            [
                'active' => $active ?? Omitted::VALUE,
                'anchorsiteOverride' => $anchorsiteOverride,
                'androidPushCredentialID' => $androidPushCredentialID,
                'bridgeGenerateComfortNoiseOnCn' => $bridgeGenerateComfortNoiseOnCn,
                'callCostInWebhooks' => $callCostInWebhooks,
                'confirmBlindTransfer' => $confirmBlindTransfer,
                'connectionName' => $connectionName ?? Omitted::VALUE,
                'defaultOnHoldComfortNoiseEnabled' => $defaultOnHoldComfortNoiseEnabled,
                'dtmfType' => $dtmfType,
                'encodeContactHeaderEnabled' => $encodeContactHeaderEnabled,
                'encryptedMedia' => $encryptedMedia,
                'inbound' => $inbound ?? Omitted::VALUE,
                'iosPushCredentialID' => $iosPushCredentialID,
                'jitterBuffer' => $jitterBuffer ?? Omitted::VALUE,
                'noiseSuppression' => $noiseSuppression ?? Omitted::VALUE,
                'noiseSuppressionDetails' => $noiseSuppressionDetails ?? Omitted::VALUE,
                'onnetT38PassthroughEnabled' => $onnetT38PassthroughEnabled,
                'outbound' => $outbound ?? Omitted::VALUE,
                'rtcpSettings' => $rtcpSettings ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
                'transferCallerID' => $transferCallerID,
                'transportProtocol' => $transportProtocol,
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
     * Retrieves the details of an existing ip connection.
     *
     * @param string $id IP Connection ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IPConnectionGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates settings of an existing IP connection.
     *
     * @param string $id identifies the type of resource
     * @param bool $active Defaults to true
     * @param AnchorsiteOverride|value-of<AnchorsiteOverride> $anchorsiteOverride `Latency` directs Telnyx to route media through the site with the lowest round-trip time to the user's connection. Telnyx calculates this time using ICMP ping messages. This can be disabled by specifying a site to handle all media.
     * @param string|Omitted|null $androidPushCredentialID The uuid of the push credential for Android
     * @param bool $bridgeGenerateComfortNoiseOnCn Stores the connection preference for generating silent RTP toward the opposite call leg when comfort-noise packets (CN, payload type 13) are received during hold. Optional; omitting this field preserves the saved value. Only JSON true and false are accepted; null and non-boolean values are rejected. This preference is independent of default_on_hold_comfort_noise_enabled and does not modify that setting. This API provisions the preference; call-processing behavior is implemented separately.
     * @param bool $callCostInWebhooks specifies if call cost webhooks should be sent for this connection
     * @param bool $confirmBlindTransfer Whether confirmed blind-transfer handling is requested for this SIP connection. Optional. Omit this field to keep the saved value, or send false to disable the preference. Only JSON true and false are accepted. Null and non-boolean values return HTTP 422. Call handling depends on runtime support.
     * @param bool $conversationPersistence Whether conversation persistence is enabled for this connection. When enabled, calls handled by the connection are transcribed, stored, and indexed. Defaults to false.
     * @param bool $defaultOnHoldComfortNoiseEnabled When enabled, Telnyx will generate comfort noise when you place the call on hold. If disabled, you will need to generate comfort noise or on hold music to avoid RTP timeout.
     * @param DtmfType|value-of<DtmfType> $dtmfType Sets the type of DTMF digits sent from Telnyx to this Connection. Note that DTMF digits sent to Telnyx will be accepted in all formats.
     * @param bool $encodeContactHeaderEnabled encode the SIP contact header sent by Telnyx to avoid issues for NAT or ALG scenarios
     * @param Omitted|EncryptedMedia|value-of<EncryptedMedia>|null $encryptedMedia Enable use of SRTP for encryption. Can only be set when the SIP signaling transport protocol is TLS.
     * @param InboundIP|InboundIPShape $inbound
     * @param string|Omitted|null $iosPushCredentialID The uuid of the push credential for Ios
     * @param ConnectionJitterBuffer|ConnectionJitterBufferShape $jitterBuffer Configuration options for Jitter Buffer. Enables Jitter Buffer for RTP streams of SIP Trunking calls. The feature is off unless enabled. You may define min and max values in msec for customized buffering behaviors. Larger values add latency but tolerate more jitter, while smaller values reduce latency but are more sensitive to jitter and reordering.
     * @param ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression> $noiseSuppression Controls when noise suppression is applied to calls. When set to 'inbound', noise suppression is applied to incoming audio. When set to 'outbound', it's applied to outgoing audio. When set to 'both', it's applied in both directions. When set to 'disabled', noise suppression is turned off.
     * @param ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape $noiseSuppressionDetails Configuration options for noise suppression. These settings are stored regardless of the noise_suppression value, but only take effect when noise_suppression is not 'disabled'. If you disable noise suppression and later re-enable it, the previously configured settings will be used.
     * @param bool $onnetT38PassthroughEnabled Enable on-net T38 if you prefer the sender and receiver negotiating T38 directly if both are on the Telnyx network. If this is disabled, Telnyx will be able to use T38 on just one leg of the call depending on each leg's settings.
     * @param OutboundIP|OutboundIPShape $outbound
     * @param ConnectionRtcpSettings|ConnectionRtcpSettingsShape $rtcpSettings
     * @param list<string> $tags tags associated with the connection
     * @param \Telnyx\IPConnections\IPConnectionUpdateParams\TransferCallerID|value-of<\Telnyx\IPConnections\IPConnectionUpdateParams\TransferCallerID> $transferCallerID Selects the caller ID presented to the destination of a SIP REFER transfer: from-transferee uses the number of the party being transferred, from-transferor the number of the party initiating the transfer. Optional; omitting this field preserves the saved value. Only from-transferee and from-transferor are accepted; null and other values are rejected. This API provisions the preference; dialplan behavior is implemented separately.
     * @param \Telnyx\IPConnections\IPConnectionUpdateParams\TransportProtocol|value-of<\Telnyx\IPConnections\IPConnectionUpdateParams\TransportProtocol> $transportProtocol One of UDP, TLS, or TCP. Applies only to connections with IP authentication or FQDN authentication.
     * @param \Telnyx\IPConnections\IPConnectionUpdateParams\WebhookAPIVersion|value-of<\Telnyx\IPConnections\IPConnectionUpdateParams\WebhookAPIVersion> $webhookAPIVersion determines which webhook format will be used, Telnyx API v1 or v2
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
        ?bool $conversationPersistence = null,
        bool $defaultOnHoldComfortNoiseEnabled = true,
        DtmfType|string $dtmfType = 'RFC 2833',
        bool $encodeContactHeaderEnabled = false,
        Omitted|EncryptedMedia|string|null $encryptedMedia = Omitted::VALUE,
        InboundIP|array|null $inbound = null,
        string|Omitted|null $iosPushCredentialID = Omitted::VALUE,
        ConnectionJitterBuffer|array|null $jitterBuffer = null,
        ConnectionNoiseSuppression|string|null $noiseSuppression = null,
        ConnectionNoiseSuppressionDetails|array|null $noiseSuppressionDetails = null,
        bool $onnetT38PassthroughEnabled = false,
        OutboundIP|array|null $outbound = null,
        ConnectionRtcpSettings|array|null $rtcpSettings = null,
        ?array $tags = null,
        \Telnyx\IPConnections\IPConnectionUpdateParams\TransferCallerID|string $transferCallerID = 'from-transferee',
        \Telnyx\IPConnections\IPConnectionUpdateParams\TransportProtocol|string $transportProtocol = 'UDP',
        \Telnyx\IPConnections\IPConnectionUpdateParams\WebhookAPIVersion|string $webhookAPIVersion = '1',
        string|Omitted|null $webhookEventFailoverURL = Omitted::VALUE,
        ?string $webhookEventURL = null,
        int|Omitted|null $webhookTimeoutSecs = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IPConnectionUpdateResponse {
        $params = array_filter(
            [
                'active' => $active ?? Omitted::VALUE,
                'anchorsiteOverride' => $anchorsiteOverride,
                'androidPushCredentialID' => $androidPushCredentialID,
                'bridgeGenerateComfortNoiseOnCn' => $bridgeGenerateComfortNoiseOnCn,
                'callCostInWebhooks' => $callCostInWebhooks,
                'confirmBlindTransfer' => $confirmBlindTransfer ?? Omitted::VALUE,
                'connectionName' => $connectionName ?? Omitted::VALUE,
                'conversationPersistence' => $conversationPersistence ?? Omitted::VALUE,
                'defaultOnHoldComfortNoiseEnabled' => $defaultOnHoldComfortNoiseEnabled,
                'dtmfType' => $dtmfType,
                'encodeContactHeaderEnabled' => $encodeContactHeaderEnabled,
                'encryptedMedia' => $encryptedMedia,
                'inbound' => $inbound ?? Omitted::VALUE,
                'iosPushCredentialID' => $iosPushCredentialID,
                'jitterBuffer' => $jitterBuffer ?? Omitted::VALUE,
                'noiseSuppression' => $noiseSuppression ?? Omitted::VALUE,
                'noiseSuppressionDetails' => $noiseSuppressionDetails ?? Omitted::VALUE,
                'onnetT38PassthroughEnabled' => $onnetT38PassthroughEnabled,
                'outbound' => $outbound ?? Omitted::VALUE,
                'rtcpSettings' => $rtcpSettings ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
                'transferCallerID' => $transferCallerID,
                'transportProtocol' => $transportProtocol,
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
     * Returns a paginated list of your IP-based SIP connections, with support for filtering and sorting.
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
     * @return DefaultFlatPagination<IPConnection>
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
     * Permanently deletes the specified IP connection from your account.
     *
     * @param string $id identifies the type of resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IPConnectionDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
