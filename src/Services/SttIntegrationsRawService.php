<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\SttIntegrationsRawContract;
use Telnyx\SttIntegrations\CommunitySttEngine;
use Telnyx\SttIntegrations\CommunitySttEngineModel;
use Telnyx\SttIntegrations\CommunitySttEngineStatus;
use Telnyx\SttIntegrations\CommunitySttEngineVisibility;
use Telnyx\SttIntegrations\SttIntegrationCreateParams;
use Telnyx\SttIntegrations\SttIntegrationCreateParams\SupportedEncoding;
use Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse;
use Telnyx\SttIntegrations\SttIntegrationListParams;
use Telnyx\SttIntegrations\SttIntegrationListParams\Page;
use Telnyx\SttIntegrations\SttIntegrationListResponse;
use Telnyx\SttIntegrations\SttIntegrationReplaceParams;
use Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams;
use Telnyx\SttIntegrations\SttIntegrationUpdateParams;

/**
 * Register and manage speech-to-text (STT) engines you publish, and find the public engines other organizations published, so an AI Assistant, TeXML, Call Control or a WebSocket session can transcribe with one, using your own key for it, instead of a Telnyx-integrated vendor.
 *
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationListParams\Page
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page as PageShape1
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SttIntegrationsRawService implements SttIntegrationsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Register a WebSocket speech-to-text engine. The engine starts at `status: draft` and cannot serve other organizations' traffic until an admin approves it (your own organization can try it with its own key meanwhile). It is `visibility: private` unless you set `public`: a private engine can be used only by your organization, a public one by any organization once it is `active`. See the [Community STT engines guide](/docs/voice/stt/community-engines) for the full review flow.
     *
     * `websocket_url` must be `wss://` with a real host; a plain `ws://` URL is rejected, and so is a credential embedded in it. Callers bring their own key for your engine: Telnyx stores none, so there is nothing to register here. The engine needs at least one `models` entry.
     *
     * @param array{
     *   models: list<CommunitySttEngineModel|CommunitySttEngineModelShape>,
     *   name: string,
     *   websocketURL: string,
     *   connectTimeoutMs?: int,
     *   contactEmail?: string,
     *   dataRetentionPolicyURL?: string,
     *   defaultModel?: string|null,
     *   documentationURL?: string,
     *   fallbackEngine?: string,
     *   supportedEncodings?: list<SupportedEncoding|value-of<SupportedEncoding>>,
     *   supportedSampleRates?: list<int>,
     *   visibility?: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
     * }|SttIntegrationCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function create(
        array|SttIntegrationCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SttIntegrationCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'stt_integrations',
            body: (object) $parsed,
            options: $options,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * Retrieve one of your own community STT engines by ID.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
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
            path: ['stt_integrations/%1$s', $id],
            options: $requestOptions,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * Update one of your own community STT engines. `PATCH` behaves the same as `PUT`: only the fields you send are changed. `name` cannot be changed after creation: it may be sent only if it equals the engine's current name, otherwise the request is rejected with a `422`. Changing `websocket_url`, any `supported_*` field, `models` (including any model's `supported_languages`), `default_model`, or narrowing-to-public `visibility` invalidates an existing approval — the engine returns to `review_status: null` and must be re-reviewed, since what was approved is no longer what's being served.
     *
     * @param string $id unique identifier of the community STT engine
     * @param array{
     *   connectTimeoutMs?: int,
     *   contactEmail?: string|null,
     *   dataRetentionPolicyURL?: string|null,
     *   defaultModel?: string,
     *   documentationURL?: string|null,
     *   fallbackEngine?: string|null,
     *   models?: list<CommunitySttEngineModel|CommunitySttEngineModelShape>,
     *   name?: string,
     *   supportedEncodings?: list<SttIntegrationUpdateParams\SupportedEncoding|value-of<SttIntegrationUpdateParams\SupportedEncoding>>,
     *   supportedSampleRates?: list<int>,
     *   visibility?: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
     *   websocketURL?: string,
     * }|SttIntegrationUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|SttIntegrationUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SttIntegrationUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['stt_integrations/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * List every community STT engine your organization has registered, at any status or visibility. Use `GET /stt_integrations/discoverable` instead to also see other organizations' public, active engines.
     *
     * @param array{
     *   page?: Page|PageShape,
     *   status?: CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>,
     *   visibility?: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
     * }|SttIntegrationListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SttIntegrationListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|SttIntegrationListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SttIntegrationListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'stt_integrations',
            query: $parsed,
            options: $options,
            convert: SttIntegrationListResponse::class,
        );
    }

    /**
     * @api
     *
     * Delete one of your own community STT engines. The engine disappears from every listing and lookup and can no longer serve traffic, but its `name` stays reserved for your organization: no other organization can register it, and you can register it again later. An assistant or call still configured with that engine name cannot use it until an engine with that name exists again.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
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
            path: ['stt_integrations/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Pause an `active` engine so it stops serving traffic, without deleting it. Owner-initiated and owner-reversible via `enable`. Only an `active` engine can be disabled. While an engine is disabled, no organization can use it, including other organizations if it is `public`.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['stt_integrations/%1$s/disable', $id],
            options: $requestOptions,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * Resume a `disabled` engine. Only a `disabled` engine can be enabled — this cannot clear a Telnyx-initiated `suspended` status (an SLA or abuse action). Contact support if your engine is suspended.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['stt_integrations/%1$s/enable', $id],
            options: $requestOptions,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * Update one of your own community STT engines. Only the fields you send are changed. `name` cannot be changed after creation: it may be sent only if it equals the engine's current name, otherwise the request is rejected with a `422`. Changing `websocket_url`, any `supported_*` field, `models` (including any model's `supported_languages`), `default_model`, or narrowing-to-public `visibility` invalidates an existing approval — the engine returns to `review_status: null` and must be re-reviewed, since what was approved is no longer what's being served.
     *
     * @param string $id unique identifier of the community STT engine
     * @param array{
     *   connectTimeoutMs?: int,
     *   contactEmail?: string|null,
     *   dataRetentionPolicyURL?: string|null,
     *   defaultModel?: string,
     *   documentationURL?: string|null,
     *   fallbackEngine?: string|null,
     *   models?: list<CommunitySttEngineModel|CommunitySttEngineModelShape>,
     *   name?: string,
     *   supportedEncodings?: list<SttIntegrationReplaceParams\SupportedEncoding|value-of<SttIntegrationReplaceParams\SupportedEncoding>>,
     *   supportedSampleRates?: list<int>,
     *   visibility?: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
     *   websocketURL?: string,
     * }|SttIntegrationReplaceParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CommunitySttEngine>
     *
     * @throws APIException
     */
    public function replace(
        string $id,
        array|SttIntegrationReplaceParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SttIntegrationReplaceParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['stt_integrations/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: CommunitySttEngine::class,
        );
    }

    /**
     * @api
     *
     * List every engine you own (any status or visibility), plus every other organization's engine that is `visibility: public` and `status: active`. Each entry is redacted to the fields needed to reference the engine — no owner identifiers, contact details or review-workflow detail, even for your own rows. A row with `status: active` can be used: set `transcription.model` to the row's `name`, or to `<name>/<model>` for one of its models, and `transcription.api_key_ref` to your own key for the engine (see its `documentation_url`). Your own `draft` engine can be tried by your organization only; your `disabled` and `suspended` engines are listed too, but cannot serve traffic. Using another organization's engine sends your callers' audio to the publisher's server, so check its `data_retention_policy_url` first. The publisher can withdraw a public engine at any time (by making it private, disabling or deleting it), after which calls that name it stop transcribing with it.
     *
     * @param array{
     *   page?: SttIntegrationRetrieveDiscoverableParams\Page|PageShape1,
     *   status?: CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>,
     *   visibility?: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
     * }|SttIntegrationRetrieveDiscoverableParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SttIntegrationGetDiscoverableResponse>
     *
     * @throws APIException
     */
    public function retrieveDiscoverable(
        array|SttIntegrationRetrieveDiscoverableParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SttIntegrationRetrieveDiscoverableParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'stt_integrations/discoverable',
            query: $parsed,
            options: $options,
            convert: SttIntegrationGetDiscoverableResponse::class,
        );
    }
}
