<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\SttIntegrationsContract;
use Telnyx\SttIntegrations\CommunitySttEngine;
use Telnyx\SttIntegrations\CommunitySttEngineModel;
use Telnyx\SttIntegrations\CommunitySttEngineStatus;
use Telnyx\SttIntegrations\CommunitySttEngineVisibility;
use Telnyx\SttIntegrations\SttIntegrationCreateParams\SupportedEncoding;
use Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse;
use Telnyx\SttIntegrations\SttIntegrationListParams\Page;
use Telnyx\SttIntegrations\SttIntegrationListResponse;

/**
 * Register and manage speech-to-text (STT) engines you publish, and find the public engines other organizations published, so an AI Assistant, TeXML, Call Control or a WebSocket session can transcribe with one, using your own key for it, instead of a Telnyx-integrated vendor.
 *
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationListParams\Page
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page as PageShape1
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SttIntegrationsService implements SttIntegrationsContract
{
    /**
     * @api
     */
    public SttIntegrationsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SttIntegrationsRawService($client);
    }

    /**
     * @api
     *
     * Register a WebSocket speech-to-text engine. The engine starts at `status: draft` and cannot serve other organizations' traffic until an admin approves it (your own organization can try it with its own key meanwhile). It is `visibility: private` unless you set `public`: a private engine can be used only by your organization, a public one by any organization once it is `active`. See the [Community STT engines guide](/docs/voice/stt/community-engines) for the full review flow.
     *
     * `websocket_url` must be `wss://` with a real host; a plain `ws://` URL is rejected, and so is a credential embedded in it. Callers bring their own key for your engine: Telnyx stores none, so there is nothing to register here. The engine needs at least one `models` entry.
     *
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape> $models The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     * @param string $name The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     * @param string $websocketURL The engine's WebSocket endpoint. Must be a `wss://` URL with a host on the public internet: plaintext `ws://`, private, loopback, link-local, shared (carrier-grade NAT), benchmarking, documentation, multicast and reserved addresses, numeric spellings of an address other than the plain dotted form, and internal hostnames (single-label names and names ending in `.local`, `.internal`, `.consul`, `.svc` or `.telnyx.io`, for example) are rejected. Do not embed credentials in the URL: a query parameter whose name looks like a credential (it contains `token`, `key`, `secret`, `password`, `pwd`, `auth`, `credential` or `bearer`) is rejected, and callers send their own key.
     * @param int $connectTimeoutMs how long a caller waits for your engine's WebSocket handshake before giving up
     * @param string $contactEmail not shown on `GET /stt_integrations/discoverable`; visible only on your own engine record
     * @param string|Omitted|null $defaultModel The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     * @param string $documentationURL An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Shown in `GET /stt_integrations/discoverable`.
     * @param string $fallbackEngine stored for your own reference only — not currently read by any caller, so setting it has no effect on call behavior yet
     * @param list<SupportedEncoding|value-of<SupportedEncoding>> $supportedEncodings Audio formats your engine accepts: any of `linear16`, `linear32`, `mulaw`, `alaw`, `opus`, `amr_nb` and `speex`. It must include `linear32`, the format calls and AI Assistants send. Declaring none (or an empty list) means your engine receives `linear16`, `linear32`, `mulaw` or `alaw`; to receive `opus`, `amr_nb` or `speex`, list them.
     * @param list<int> $supportedSampleRates Audio sample rates (Hz) your engine accepts, from 1 to 48000. It must include `16000`, the rate calls and AI Assistants send. Declaring none (or an empty list) means your engine receives 8000 or 16000 Hz audio; to receive any other rate, list it.
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        array $models,
        string $name,
        string $websocketURL,
        int $connectTimeoutMs = 3000,
        ?string $contactEmail = null,
        ?string $dataRetentionPolicyURL = null,
        string|Omitted|null $defaultModel = Omitted::VALUE,
        ?string $documentationURL = null,
        ?string $fallbackEngine = null,
        ?array $supportedEncodings = null,
        ?array $supportedSampleRates = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        RequestOptions|array|null $requestOptions = null,
    ): CommunitySttEngine {
        $params = array_filter(
            [
                'models' => $models,
                'name' => $name,
                'websocketURL' => $websocketURL,
                'connectTimeoutMs' => $connectTimeoutMs,
                'contactEmail' => $contactEmail ?? Omitted::VALUE,
                'dataRetentionPolicyURL' => $dataRetentionPolicyURL ?? Omitted::VALUE,
                'defaultModel' => $defaultModel,
                'documentationURL' => $documentationURL ?? Omitted::VALUE,
                'fallbackEngine' => $fallbackEngine ?? Omitted::VALUE,
                'supportedEncodings' => $supportedEncodings ?? Omitted::VALUE,
                'supportedSampleRates' => $supportedSampleRates ?? Omitted::VALUE,
                'visibility' => $visibility ?? Omitted::VALUE,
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
     * Retrieve one of your own community STT engines by ID.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update one of your own community STT engines. `PATCH` behaves the same as `PUT`: only the fields you send are changed. `name` cannot be changed after creation: it may be sent only if it equals the engine's current name, otherwise the request is rejected with a `422`. Changing `websocket_url`, any `supported_*` field, `models` (including any model's `supported_languages`), `default_model`, or narrowing-to-public `visibility` invalidates an existing approval — the engine returns to `review_status: null` and must be re-reviewed, since what was approved is no longer what's being served.
     *
     * @param string $id unique identifier of the community STT engine
     * @param string|Omitted|null $contactEmail send `null` to clear it; omit the field to leave it unchanged
     * @param string|Omitted|null $dataRetentionPolicyURL send `null` to clear it; omit the field to leave it unchanged
     * @param string $defaultModel The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     * @param string|Omitted|null $documentationURL An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Send `null` to clear it; omit the field to leave it unchanged.
     * @param string|Omitted|null $fallbackEngine send `null` to clear it; omit the field to leave it unchanged
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape> $models The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     * @param string $name The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     * @param list<\Telnyx\SttIntegrations\SttIntegrationUpdateParams\SupportedEncoding|value-of<\Telnyx\SttIntegrations\SttIntegrationUpdateParams\SupportedEncoding>> $supportedEncodings Audio formats your engine accepts: any of `linear16`, `linear32`, `mulaw`, `alaw`, `opus`, `amr_nb` and `speex`. It must include `linear32`, the format calls and AI Assistants send. Declaring none (or an empty list) means your engine receives `linear16`, `linear32`, `mulaw` or `alaw`; to receive `opus`, `amr_nb` or `speex`, list them.
     * @param list<int> $supportedSampleRates Audio sample rates (Hz) your engine accepts, from 1 to 48000. It must include `16000`, the rate calls and AI Assistants send. Declaring none (or an empty list) means your engine receives 8000 or 16000 Hz audio; to receive any other rate, list it.
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     * @param string $websocketURL must be a `wss://` URL with a host on the public internet; the same rules as when registering
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?int $connectTimeoutMs = null,
        string|Omitted|null $contactEmail = Omitted::VALUE,
        string|Omitted|null $dataRetentionPolicyURL = Omitted::VALUE,
        ?string $defaultModel = null,
        string|Omitted|null $documentationURL = Omitted::VALUE,
        string|Omitted|null $fallbackEngine = Omitted::VALUE,
        ?array $models = null,
        ?string $name = null,
        ?array $supportedEncodings = null,
        ?array $supportedSampleRates = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        ?string $websocketURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): CommunitySttEngine {
        $params = array_filter(
            [
                'connectTimeoutMs' => $connectTimeoutMs ?? Omitted::VALUE,
                'contactEmail' => $contactEmail,
                'dataRetentionPolicyURL' => $dataRetentionPolicyURL,
                'defaultModel' => $defaultModel ?? Omitted::VALUE,
                'documentationURL' => $documentationURL,
                'fallbackEngine' => $fallbackEngine,
                'models' => $models ?? Omitted::VALUE,
                'name' => $name ?? Omitted::VALUE,
                'supportedEncodings' => $supportedEncodings ?? Omitted::VALUE,
                'supportedSampleRates' => $supportedSampleRates ?? Omitted::VALUE,
                'visibility' => $visibility ?? Omitted::VALUE,
                'websocketURL' => $websocketURL ?? Omitted::VALUE,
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
     * List every community STT engine your organization has registered, at any status or visibility. Use `GET /stt_integrations/discoverable` instead to also see other organizations' public, active engines.
     *
     * @param Page|PageShape $page Consolidated page parameter (deepObject style). Originally: page[size], page[number]
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus> $status filter by status
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility filter by visibility
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        Page|array|null $page = null,
        CommunitySttEngineStatus|string|null $status = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        RequestOptions|array|null $requestOptions = null,
    ): SttIntegrationListResponse {
        $params = array_filter(
            [
                'page' => $page ?? Omitted::VALUE,
                'status' => $status ?? Omitted::VALUE,
                'visibility' => $visibility ?? Omitted::VALUE,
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
     * Delete one of your own community STT engines. The engine disappears from every listing and lookup and can no longer serve traffic, but its `name` stays reserved for your organization: no other organization can register it, and you can register it again later. An assistant or call still configured with that engine name cannot use it until an engine with that name exists again.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Pause an `active` engine so it stops serving traffic, without deleting it. Owner-initiated and owner-reversible via `enable`. Only an `active` engine can be disabled. While an engine is disabled, no organization can use it, including other organizations if it is `public`.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->disable($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Resume a `disabled` engine. Only a `disabled` engine can be enabled — this cannot clear a Telnyx-initiated `suspended` status (an SLA or abuse action). Contact support if your engine is suspended.
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enable($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update one of your own community STT engines. Only the fields you send are changed. `name` cannot be changed after creation: it may be sent only if it equals the engine's current name, otherwise the request is rejected with a `422`. Changing `websocket_url`, any `supported_*` field, `models` (including any model's `supported_languages`), `default_model`, or narrowing-to-public `visibility` invalidates an existing approval — the engine returns to `review_status: null` and must be re-reviewed, since what was approved is no longer what's being served.
     *
     * @param string $id unique identifier of the community STT engine
     * @param string|Omitted|null $contactEmail send `null` to clear it; omit the field to leave it unchanged
     * @param string|Omitted|null $dataRetentionPolicyURL send `null` to clear it; omit the field to leave it unchanged
     * @param string $defaultModel The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     * @param string|Omitted|null $documentationURL An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Send `null` to clear it; omit the field to leave it unchanged.
     * @param string|Omitted|null $fallbackEngine send `null` to clear it; omit the field to leave it unchanged
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape> $models The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     * @param string $name The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     * @param list<\Telnyx\SttIntegrations\SttIntegrationReplaceParams\SupportedEncoding|value-of<\Telnyx\SttIntegrations\SttIntegrationReplaceParams\SupportedEncoding>> $supportedEncodings Audio formats your engine accepts: any of `linear16`, `linear32`, `mulaw`, `alaw`, `opus`, `amr_nb` and `speex`. It must include `linear32`, the format calls and AI Assistants send. Declaring none (or an empty list) means your engine receives `linear16`, `linear32`, `mulaw` or `alaw`; to receive `opus`, `amr_nb` or `speex`, list them.
     * @param list<int> $supportedSampleRates Audio sample rates (Hz) your engine accepts, from 1 to 48000. It must include `16000`, the rate calls and AI Assistants send. Declaring none (or an empty list) means your engine receives 8000 or 16000 Hz audio; to receive any other rate, list it.
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     * @param string $websocketURL must be a `wss://` URL with a host on the public internet; the same rules as when registering
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function replace(
        string $id,
        ?int $connectTimeoutMs = null,
        string|Omitted|null $contactEmail = Omitted::VALUE,
        string|Omitted|null $dataRetentionPolicyURL = Omitted::VALUE,
        ?string $defaultModel = null,
        string|Omitted|null $documentationURL = Omitted::VALUE,
        string|Omitted|null $fallbackEngine = Omitted::VALUE,
        ?array $models = null,
        ?string $name = null,
        ?array $supportedEncodings = null,
        ?array $supportedSampleRates = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        ?string $websocketURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): CommunitySttEngine {
        $params = array_filter(
            [
                'connectTimeoutMs' => $connectTimeoutMs ?? Omitted::VALUE,
                'contactEmail' => $contactEmail,
                'dataRetentionPolicyURL' => $dataRetentionPolicyURL,
                'defaultModel' => $defaultModel ?? Omitted::VALUE,
                'documentationURL' => $documentationURL,
                'fallbackEngine' => $fallbackEngine,
                'models' => $models ?? Omitted::VALUE,
                'name' => $name ?? Omitted::VALUE,
                'supportedEncodings' => $supportedEncodings ?? Omitted::VALUE,
                'supportedSampleRates' => $supportedSampleRates ?? Omitted::VALUE,
                'visibility' => $visibility ?? Omitted::VALUE,
                'websocketURL' => $websocketURL ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->replace($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List every engine you own (any status or visibility), plus every other organization's engine that is `visibility: public` and `status: active`. Each entry is redacted to the fields needed to reference the engine — no owner identifiers, contact details or review-workflow detail, even for your own rows. A row with `status: active` can be used: set `transcription.model` to the row's `name`, or to `<name>/<model>` for one of its models, and `transcription.api_key_ref` to your own key for the engine (see its `documentation_url`). Your own `draft` engine can be tried by your organization only; your `disabled` and `suspended` engines are listed too, but cannot serve traffic. Using another organization's engine sends your callers' audio to the publisher's server, so check its `data_retention_policy_url` first. The publisher can withdraw a public engine at any time (by making it private, disabling or deleting it), after which calls that name it stop transcribing with it.
     *
     * @param \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page|PageShape1 $page Consolidated page parameter (deepObject style). Originally: page[size], page[number]
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus> $status filter by status
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility filter by visibility
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveDiscoverable(
        \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page|array|null $page = null,
        CommunitySttEngineStatus|string|null $status = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        RequestOptions|array|null $requestOptions = null,
    ): SttIntegrationGetDiscoverableResponse {
        $params = array_filter(
            [
                'page' => $page ?? Omitted::VALUE,
                'status' => $status ?? Omitted::VALUE,
                'visibility' => $visibility ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveDiscoverable(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
