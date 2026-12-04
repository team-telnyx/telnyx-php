<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\SttIntegrations\CommunitySttEngine;
use Telnyx\SttIntegrations\CommunitySttEngineModel;
use Telnyx\SttIntegrations\CommunitySttEngineStatus;
use Telnyx\SttIntegrations\CommunitySttEngineVisibility;
use Telnyx\SttIntegrations\SttIntegrationCreateParams\SupportedEncoding;
use Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse;
use Telnyx\SttIntegrations\SttIntegrationListParams\Page;
use Telnyx\SttIntegrations\SttIntegrationListResponse;

/**
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationListParams\Page
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page as PageShape1
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SttIntegrationsContract
{
    /**
     * @api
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
    ): CommunitySttEngine;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine;

    /**
     * @api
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
    ): CommunitySttEngine;

    /**
     * @api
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
    ): SttIntegrationListResponse;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine;

    /**
     * @api
     *
     * @param string $id unique identifier of the community STT engine
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): CommunitySttEngine;

    /**
     * @api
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
    ): CommunitySttEngine;

    /**
     * @api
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
    ): SttIntegrationGetDiscoverableResponse;
}
