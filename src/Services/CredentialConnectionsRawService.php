<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\ConnectionJitterBuffer;
use Telnyx\ConnectionNoiseSuppressionDetails;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\CredentialConnections\AnchorsiteOverride;
use Telnyx\CredentialConnections\ConnectionNoiseSuppression;
use Telnyx\CredentialConnections\ConnectionRtcpSettings;
use Telnyx\CredentialConnections\CredentialConnection;
use Telnyx\CredentialConnections\CredentialConnectionCreateParams;
use Telnyx\CredentialConnections\CredentialConnectionCreateParams\SipUriCallingPreference;
use Telnyx\CredentialConnections\CredentialConnectionCreateParams\TransferCallerID;
use Telnyx\CredentialConnections\CredentialConnectionCreateParams\WebhookAPIVersion;
use Telnyx\CredentialConnections\CredentialConnectionDeleteResponse;
use Telnyx\CredentialConnections\CredentialConnectionGetResponse;
use Telnyx\CredentialConnections\CredentialConnectionListParams;
use Telnyx\CredentialConnections\CredentialConnectionListParams\Filter;
use Telnyx\CredentialConnections\CredentialConnectionListParams\Sort;
use Telnyx\CredentialConnections\CredentialConnectionNewResponse;
use Telnyx\CredentialConnections\CredentialConnectionUpdateParams;
use Telnyx\CredentialConnections\CredentialConnectionUpdateResponse;
use Telnyx\CredentialConnections\CredentialInbound;
use Telnyx\CredentialConnections\CredentialOutbound;
use Telnyx\CredentialConnections\DtmfType;
use Telnyx\CredentialConnections\EncryptedMedia;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\CredentialConnectionsRawContract;

/**
 * Credential connection operations.
 *
 * @phpstan-import-type FilterShape from \Telnyx\CredentialConnections\CredentialConnectionListParams\Filter
 * @phpstan-import-type CredentialInboundShape from \Telnyx\CredentialConnections\CredentialInbound
 * @phpstan-import-type ConnectionJitterBufferShape from \Telnyx\ConnectionJitterBuffer
 * @phpstan-import-type ConnectionNoiseSuppressionDetailsShape from \Telnyx\ConnectionNoiseSuppressionDetails
 * @phpstan-import-type CredentialOutboundShape from \Telnyx\CredentialConnections\CredentialOutbound
 * @phpstan-import-type ConnectionRtcpSettingsShape from \Telnyx\CredentialConnections\ConnectionRtcpSettings
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class CredentialConnectionsRawService implements CredentialConnectionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new credential-based SIP connection. Credential connections authenticate with a username and password rather than by IP address.
     *
     * @param array{
     *   connectionName: string,
     *   password: string,
     *   userName: string,
     *   active?: bool,
     *   anchorsiteOverride?: value-of<AnchorsiteOverride>,
     *   androidPushCredentialID?: string|null,
     *   bridgeGenerateComfortNoiseOnCn?: bool,
     *   callCostInWebhooks?: bool,
     *   confirmBlindTransfer?: bool,
     *   defaultOnHoldComfortNoiseEnabled?: bool,
     *   dtmfType?: DtmfType|value-of<DtmfType>,
     *   encodeContactHeaderEnabled?: bool,
     *   encryptedMedia?: EncryptedMedia|value-of<EncryptedMedia>|null,
     *   inbound?: CredentialInbound|CredentialInboundShape,
     *   iosPushCredentialID?: string|null,
     *   jitterBuffer?: ConnectionJitterBuffer|ConnectionJitterBufferShape,
     *   noiseSuppression?: ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression>,
     *   noiseSuppressionDetails?: ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape,
     *   onnetT38PassthroughEnabled?: bool,
     *   outbound?: CredentialOutbound|CredentialOutboundShape,
     *   rtcpSettings?: ConnectionRtcpSettings|ConnectionRtcpSettingsShape,
     *   sipUriCallingPreference?: SipUriCallingPreference|value-of<SipUriCallingPreference>,
     *   tags?: list<string>,
     *   transferCallerID?: TransferCallerID|value-of<TransferCallerID>,
     *   webhookAPIVersion?: WebhookAPIVersion|value-of<WebhookAPIVersion>,
     *   webhookEventFailoverURL?: string|null,
     *   webhookEventURL?: string,
     *   webhookTimeoutSecs?: int|null,
     * }|CredentialConnectionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CredentialConnectionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|CredentialConnectionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialConnectionCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'credential_connections',
            body: (object) $parsed,
            options: $options,
            convert: CredentialConnectionNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieves the details of an existing credential connection.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CredentialConnectionGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['credential_connections/%1$s', $id],
            options: $requestOptions,
            convert: CredentialConnectionGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Updates settings of an existing credential connection.
     *
     * @param string $id identifies the resource
     * @param array{
     *   active?: bool,
     *   anchorsiteOverride?: value-of<AnchorsiteOverride>,
     *   androidPushCredentialID?: string|null,
     *   bridgeGenerateComfortNoiseOnCn?: bool,
     *   callCostInWebhooks?: bool,
     *   confirmBlindTransfer?: bool,
     *   connectionName?: string,
     *   conversationPersistence?: bool,
     *   defaultOnHoldComfortNoiseEnabled?: bool,
     *   dtmfType?: DtmfType|value-of<DtmfType>,
     *   encodeContactHeaderEnabled?: bool,
     *   encryptedMedia?: EncryptedMedia|value-of<EncryptedMedia>|null,
     *   inbound?: CredentialInbound|CredentialInboundShape,
     *   iosPushCredentialID?: string|null,
     *   jitterBuffer?: ConnectionJitterBuffer|ConnectionJitterBufferShape,
     *   noiseSuppression?: ConnectionNoiseSuppression|value-of<ConnectionNoiseSuppression>,
     *   noiseSuppressionDetails?: ConnectionNoiseSuppressionDetails|ConnectionNoiseSuppressionDetailsShape,
     *   onnetT38PassthroughEnabled?: bool,
     *   outbound?: CredentialOutbound|CredentialOutboundShape,
     *   password?: string,
     *   rtcpSettings?: ConnectionRtcpSettings|ConnectionRtcpSettingsShape,
     *   sipUriCallingPreference?: CredentialConnectionUpdateParams\SipUriCallingPreference|value-of<CredentialConnectionUpdateParams\SipUriCallingPreference>,
     *   tags?: list<string>,
     *   transferCallerID?: CredentialConnectionUpdateParams\TransferCallerID|value-of<CredentialConnectionUpdateParams\TransferCallerID>,
     *   userName?: string,
     *   webhookAPIVersion?: CredentialConnectionUpdateParams\WebhookAPIVersion|value-of<CredentialConnectionUpdateParams\WebhookAPIVersion>,
     *   webhookEventFailoverURL?: string|null,
     *   webhookEventURL?: string,
     *   webhookTimeoutSecs?: int|null,
     * }|CredentialConnectionUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CredentialConnectionUpdateResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|CredentialConnectionUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialConnectionUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['credential_connections/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: CredentialConnectionUpdateResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a list of your credential connections.
     *
     * @param array{
     *   filter?: Filter|FilterShape,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   sort?: Sort|value-of<Sort>,
     * }|CredentialConnectionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<CredentialConnection>>
     *
     * @throws APIException
     */
    public function list(
        array|CredentialConnectionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialConnectionListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'credential_connections',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: CredentialConnection::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes an existing credential connection.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CredentialConnectionDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['credential_connections/%1$s', $id],
            options: $requestOptions,
            convert: CredentialConnectionDeleteResponse::class,
        );
    }
}
