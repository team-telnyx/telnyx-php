<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\SttIntegrations\SttIntegrationCreateParams\SupportedEncoding;

/**
 * Register a WebSocket speech-to-text engine. The engine starts at `status: draft` and cannot serve other organizations' traffic until an admin approves it (your own organization can try it with its own key meanwhile). It is `visibility: private` unless you set `public`: a private engine can be used only by your organization, a public one by any organization once it is `active`. See the [Community STT engines guide](/docs/voice/stt/community-engines) for the full review flow.
 *
 * `websocket_url` must be `wss://` with a real host; a plain `ws://` URL is rejected, and so is a credential embedded in it. Callers bring their own key for your engine: Telnyx stores none, so there is nothing to register here. The engine needs at least one `models` entry.
 *
 * @see Telnyx\Services\SttIntegrationsService::create()
 *
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 *
 * @phpstan-type SttIntegrationCreateParamsShape = array{
 *   models: list<CommunitySttEngineModel|CommunitySttEngineModelShape>,
 *   name: string,
 *   websocketURL: string,
 *   connectTimeoutMs?: int|null,
 *   contactEmail?: string|null,
 *   dataRetentionPolicyURL?: string|null,
 *   defaultModel?: string|null,
 *   documentationURL?: string|null,
 *   fallbackEngine?: string|null,
 *   supportedEncodings?: list<SupportedEncoding|value-of<SupportedEncoding>>|null,
 *   supportedSampleRates?: list<int>|null,
 *   visibility?: null|CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
 * }
 */
final class SttIntegrationCreateParams implements BaseModel
{
    /** @use SdkModel<SttIntegrationCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     *
     * @var list<CommunitySttEngineModel> $models
     */
    #[Required(list: CommunitySttEngineModel::class)]
    public array $models;

    /**
     * The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     */
    #[Required]
    public string $name;

    /**
     * The engine's WebSocket endpoint. Must be a `wss://` URL with a host on the public internet: plaintext `ws://`, private, loopback, link-local, shared (carrier-grade NAT), benchmarking, documentation, multicast and reserved addresses, numeric spellings of an address other than the plain dotted form, and internal hostnames (single-label names and names ending in `.local`, `.internal`, `.consul`, `.svc` or `.telnyx.io`, for example) are rejected. Do not embed credentials in the URL: a query parameter whose name looks like a credential (it contains `token`, `key`, `secret`, `password`, `pwd`, `auth`, `credential` or `bearer`) is rejected, and callers send their own key.
     */
    #[Required('websocket_url')]
    public string $websocketURL;

    /**
     * How long a caller waits for your engine's WebSocket handshake before giving up.
     */
    #[Optional('connect_timeout_ms')]
    public ?int $connectTimeoutMs;

    /**
     * Not shown on `GET /stt_integrations/discoverable`; visible only on your own engine record.
     */
    #[Optional('contact_email')]
    public ?string $contactEmail;

    #[Optional('data_retention_policy_url')]
    public ?string $dataRetentionPolicyURL;

    /**
     * The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     */
    #[Optional('default_model', nullable: true)]
    public ?string $defaultModel;

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Shown in `GET /stt_integrations/discoverable`.
     */
    #[Optional('documentation_url')]
    public ?string $documentationURL;

    /**
     * Stored for your own reference only — not currently read by any caller, so setting it has no effect on call behavior yet.
     */
    #[Optional('fallback_engine')]
    public ?string $fallbackEngine;

    /**
     * Audio formats your engine accepts: any of `linear16`, `linear32`, `mulaw`, `alaw`, `opus`, `amr_nb` and `speex`. It must include `linear32`, the format calls and AI Assistants send. Declaring none (or an empty list) means your engine receives `linear16`, `linear32`, `mulaw` or `alaw`; to receive `opus`, `amr_nb` or `speex`, list them.
     *
     * @var list<value-of<SupportedEncoding>>|null $supportedEncodings
     */
    #[Optional('supported_encodings', list: SupportedEncoding::class)]
    public ?array $supportedEncodings;

    /**
     * Audio sample rates (Hz) your engine accepts, from 1 to 48000. It must include `16000`, the rate calls and AI Assistants send. Declaring none (or an empty list) means your engine receives 8000 or 16000 Hz audio; to receive any other rate, list it.
     *
     * @var list<int>|null $supportedSampleRates
     */
    #[Optional('supported_sample_rates', list: 'int')]
    public ?array $supportedSampleRates;

    /**
     * `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     *
     * @var value-of<CommunitySttEngineVisibility>|null $visibility
     */
    #[Optional(enum: CommunitySttEngineVisibility::class)]
    public ?string $visibility;

    /**
     * `new SttIntegrationCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SttIntegrationCreateParams::with(models: ..., name: ..., websocketURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SttIntegrationCreateParams)
     *   ->withModels(...)
     *   ->withName(...)
     *   ->withWebsocketURL(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape> $models
     * @param list<SupportedEncoding|value-of<SupportedEncoding>>|null $supportedEncodings
     * @param list<int>|null $supportedSampleRates
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>|null $visibility
     */
    public static function with(
        array $models,
        string $name,
        string $websocketURL,
        string|Omitted|null $defaultModel = Omitted::VALUE,
        ?int $connectTimeoutMs = null,
        ?string $contactEmail = null,
        ?string $dataRetentionPolicyURL = null,
        ?string $documentationURL = null,
        ?string $fallbackEngine = null,
        ?array $supportedEncodings = null,
        ?array $supportedSampleRates = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
    ): self {
        $self = new self;

        $self['models'] = $models;
        $self['name'] = $name;
        $self['websocketURL'] = $websocketURL;

        null !== $connectTimeoutMs && $self['connectTimeoutMs'] = $connectTimeoutMs;
        null !== $contactEmail && $self['contactEmail'] = $contactEmail;
        null !== $dataRetentionPolicyURL && $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;
        Omitted::VALUE !== $defaultModel && $self['defaultModel'] = $defaultModel;
        null !== $documentationURL && $self['documentationURL'] = $documentationURL;
        null !== $fallbackEngine && $self['fallbackEngine'] = $fallbackEngine;
        null !== $supportedEncodings && $self['supportedEncodings'] = $supportedEncodings;
        null !== $supportedSampleRates && $self['supportedSampleRates'] = $supportedSampleRates;
        null !== $visibility && $self['visibility'] = $visibility;

        return $self;
    }

    /**
     * The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     *
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape> $models
     */
    public function withModels(array $models): self
    {
        $self = clone $this;
        $self['models'] = $models;

        return $self;
    }

    /**
     * The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The engine's WebSocket endpoint. Must be a `wss://` URL with a host on the public internet: plaintext `ws://`, private, loopback, link-local, shared (carrier-grade NAT), benchmarking, documentation, multicast and reserved addresses, numeric spellings of an address other than the plain dotted form, and internal hostnames (single-label names and names ending in `.local`, `.internal`, `.consul`, `.svc` or `.telnyx.io`, for example) are rejected. Do not embed credentials in the URL: a query parameter whose name looks like a credential (it contains `token`, `key`, `secret`, `password`, `pwd`, `auth`, `credential` or `bearer`) is rejected, and callers send their own key.
     */
    public function withWebsocketURL(string $websocketURL): self
    {
        $self = clone $this;
        $self['websocketURL'] = $websocketURL;

        return $self;
    }

    /**
     * How long a caller waits for your engine's WebSocket handshake before giving up.
     */
    public function withConnectTimeoutMs(int $connectTimeoutMs): self
    {
        $self = clone $this;
        $self['connectTimeoutMs'] = $connectTimeoutMs;

        return $self;
    }

    /**
     * Not shown on `GET /stt_integrations/discoverable`; visible only on your own engine record.
     */
    public function withContactEmail(string $contactEmail): self
    {
        $self = clone $this;
        $self['contactEmail'] = $contactEmail;

        return $self;
    }

    public function withDataRetentionPolicyURL(
        string $dataRetentionPolicyURL
    ): self {
        $self = clone $this;
        $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;

        return $self;
    }

    /**
     * The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     */
    public function withDefaultModel(?string $defaultModel): self
    {
        $self = clone $this;
        $self['defaultModel'] = $defaultModel;

        return $self;
    }

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Shown in `GET /stt_integrations/discoverable`.
     */
    public function withDocumentationURL(string $documentationURL): self
    {
        $self = clone $this;
        $self['documentationURL'] = $documentationURL;

        return $self;
    }

    /**
     * Stored for your own reference only — not currently read by any caller, so setting it has no effect on call behavior yet.
     */
    public function withFallbackEngine(string $fallbackEngine): self
    {
        $self = clone $this;
        $self['fallbackEngine'] = $fallbackEngine;

        return $self;
    }

    /**
     * Audio formats your engine accepts: any of `linear16`, `linear32`, `mulaw`, `alaw`, `opus`, `amr_nb` and `speex`. It must include `linear32`, the format calls and AI Assistants send. Declaring none (or an empty list) means your engine receives `linear16`, `linear32`, `mulaw` or `alaw`; to receive `opus`, `amr_nb` or `speex`, list them.
     *
     * @param list<SupportedEncoding|value-of<SupportedEncoding>> $supportedEncodings
     */
    public function withSupportedEncodings(array $supportedEncodings): self
    {
        $self = clone $this;
        $self['supportedEncodings'] = $supportedEncodings;

        return $self;
    }

    /**
     * Audio sample rates (Hz) your engine accepts, from 1 to 48000. It must include `16000`, the rate calls and AI Assistants send. Declaring none (or an empty list) means your engine receives 8000 or 16000 Hz audio; to receive any other rate, list it.
     *
     * @param list<int> $supportedSampleRates
     */
    public function withSupportedSampleRates(array $supportedSampleRates): self
    {
        $self = clone $this;
        $self['supportedSampleRates'] = $supportedSampleRates;

        return $self;
    }

    /**
     * `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     *
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility
     */
    public function withVisibility(
        CommunitySttEngineVisibility|string $visibility
    ): self {
        $self = clone $this;
        $self['visibility'] = $visibility;

        return $self;
    }
}
