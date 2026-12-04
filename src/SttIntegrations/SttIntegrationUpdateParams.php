<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\SttIntegrations\SttIntegrationUpdateParams\SupportedEncoding;

/**
 * Update one of your own community STT engines. `PATCH` behaves the same as `PUT`: only the fields you send are changed. `name` cannot be changed after creation: it may be sent only if it equals the engine's current name, otherwise the request is rejected with a `422`. Changing `websocket_url`, any `supported_*` field, `models` (including any model's `supported_languages`), `default_model`, or narrowing-to-public `visibility` invalidates an existing approval — the engine returns to `review_status: null` and must be re-reviewed, since what was approved is no longer what's being served.
 *
 * @see Telnyx\Services\SttIntegrationsService::update()
 *
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 *
 * @phpstan-type SttIntegrationUpdateParamsShape = array{
 *   connectTimeoutMs?: int|null,
 *   contactEmail?: string|null,
 *   dataRetentionPolicyURL?: string|null,
 *   defaultModel?: string|null,
 *   documentationURL?: string|null,
 *   fallbackEngine?: string|null,
 *   models?: list<CommunitySttEngineModel|CommunitySttEngineModelShape>|null,
 *   name?: string|null,
 *   supportedEncodings?: list<SupportedEncoding|value-of<SupportedEncoding>>|null,
 *   supportedSampleRates?: list<int>|null,
 *   visibility?: null|CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
 *   websocketURL?: string|null,
 * }
 */
final class SttIntegrationUpdateParams implements BaseModel
{
    /** @use SdkModel<SttIntegrationUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional('connect_timeout_ms')]
    public ?int $connectTimeoutMs;

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    #[Optional('contact_email', nullable: true)]
    public ?string $contactEmail;

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    #[Optional('data_retention_policy_url', nullable: true)]
    public ?string $dataRetentionPolicyURL;

    /**
     * The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     */
    #[Optional('default_model')]
    public ?string $defaultModel;

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Send `null` to clear it; omit the field to leave it unchanged.
     */
    #[Optional('documentation_url', nullable: true)]
    public ?string $documentationURL;

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    #[Optional('fallback_engine', nullable: true)]
    public ?string $fallbackEngine;

    /**
     * The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     *
     * @var list<CommunitySttEngineModel>|null $models
     */
    #[Optional(list: CommunitySttEngineModel::class)]
    public ?array $models;

    /**
     * The engine's unique name, and how you select it: send it as the engine (the start of `model` on an assistant, `<name>` or `<name>/<model>`; `transcription_engine` on Call Control and WebSocket streaming; `transcriptionEngine` in TeXML) together with your own key (`api_key_ref`). 1-64 characters: lowercase letters, digits, hyphens and underscores, starting with a letter or digit. Vendor names (`deepgram`, `azure`, `telnyx`, `google`, `xai`, `assemblyai`, `speechmatics`, `soniox`, `parakeet`, `nvidia`, `omi-health`, `humain`, `reson8`, `cohere`, `fish`, `fishaudio`, `fish-audio`, `openai`, `distil-whisper`, and the spellings `omi_health`, `distil_whisper`, `fish_audio`, `deepgram-flux` and `deepgram_flux`), Deepgram's models written without the vendor (`flux`, `flux-multi`, `nova-2`, `nova-3` and `nova-3-medical`), the legacy engine codes `a` and `b`, and `custom` are reserved. Unique across all Telnyx accounts and cannot be changed after creation.
     */
    #[Optional]
    public ?string $name;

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
     * Must be a `wss://` URL with a host on the public internet; the same rules as when registering.
     */
    #[Optional('websocket_url')]
    public ?string $websocketURL;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<CommunitySttEngineModel|CommunitySttEngineModelShape>|null $models
     * @param list<SupportedEncoding|value-of<SupportedEncoding>>|null $supportedEncodings
     * @param list<int>|null $supportedSampleRates
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>|null $visibility
     */
    public static function with(
        string|Omitted|null $contactEmail = Omitted::VALUE,
        string|Omitted|null $dataRetentionPolicyURL = Omitted::VALUE,
        string|Omitted|null $documentationURL = Omitted::VALUE,
        string|Omitted|null $fallbackEngine = Omitted::VALUE,
        ?int $connectTimeoutMs = null,
        ?string $defaultModel = null,
        ?array $models = null,
        ?string $name = null,
        ?array $supportedEncodings = null,
        ?array $supportedSampleRates = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
        ?string $websocketURL = null,
    ): self {
        $self = new self;

        null !== $connectTimeoutMs && $self['connectTimeoutMs'] = $connectTimeoutMs;
        Omitted::VALUE !== $contactEmail && $self['contactEmail'] = $contactEmail;
        Omitted::VALUE !== $dataRetentionPolicyURL && $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;
        null !== $defaultModel && $self['defaultModel'] = $defaultModel;
        Omitted::VALUE !== $documentationURL && $self['documentationURL'] = $documentationURL;
        Omitted::VALUE !== $fallbackEngine && $self['fallbackEngine'] = $fallbackEngine;
        null !== $models && $self['models'] = $models;
        null !== $name && $self['name'] = $name;
        null !== $supportedEncodings && $self['supportedEncodings'] = $supportedEncodings;
        null !== $supportedSampleRates && $self['supportedSampleRates'] = $supportedSampleRates;
        null !== $visibility && $self['visibility'] = $visibility;
        null !== $websocketURL && $self['websocketURL'] = $websocketURL;

        return $self;
    }

    public function withConnectTimeoutMs(int $connectTimeoutMs): self
    {
        $self = clone $this;
        $self['connectTimeoutMs'] = $connectTimeoutMs;

        return $self;
    }

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    public function withContactEmail(?string $contactEmail): self
    {
        $self = clone $this;
        $self['contactEmail'] = $contactEmail;

        return $self;
    }

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    public function withDataRetentionPolicyURL(
        ?string $dataRetentionPolicyURL
    ): self {
        $self = clone $this;
        $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;

        return $self;
    }

    /**
     * The model used when a call names none. Must be the `name` of one of `models`. Required when the engine has more than one model; with a single model it is that model and may be omitted.
     */
    public function withDefaultModel(string $defaultModel): self
    {
        $self = clone $this;
        $self['defaultModel'] = $defaultModel;

        return $self;
    }

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it, with a host and no credentials in it, at most 2048 characters. Send `null` to clear it; omit the field to leave it unchanged.
     */
    public function withDocumentationURL(?string $documentationURL): self
    {
        $self = clone $this;
        $self['documentationURL'] = $documentationURL;

        return $self;
    }

    /**
     * Send `null` to clear it; omit the field to leave it unchanged.
     */
    public function withFallbackEngine(?string $fallbackEngine): self
    {
        $self = clone $this;
        $self['fallbackEngine'] = $fallbackEngine;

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

    /**
     * Must be a `wss://` URL with a host on the public internet; the same rules as when registering.
     */
    public function withWebsocketURL(string $websocketURL): self
    {
        $self = clone $this;
        $self['websocketURL'] = $websocketURL;

        return $self;
    }
}
