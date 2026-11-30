<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\SttIntegrations\CommunitySttEngine\ReviewStatus;

/**
 * The full record of a community STT engine you own. Select it by the engine's `name` (not its `id`), with your own key for it (`api_key_ref`): on an assistant, `model` is the name, or `<name>/<model>` for one of its `models`; on Call Control, WebSocket streaming and TeXML, the name goes in the engine field and the model in a separate field.
 *
 * @phpstan-import-type CommunitySttEngineModelShape from \Telnyx\SttIntegrations\CommunitySttEngineModel
 *
 * @phpstan-type CommunitySttEngineShape = array{
 *   id: string,
 *   defaultModel: string,
 *   models: list<CommunitySttEngineModel|CommunitySttEngineModelShape>,
 *   name: string,
 *   organizationID: string,
 *   status: CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>,
 *   userID: string,
 *   visibility: CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
 *   websocketURL: string,
 *   connectTimeoutMs?: int|null,
 *   contactEmail?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   dataRetentionPolicyURL?: string|null,
 *   documentationURL?: string|null,
 *   fallbackEngine?: string|null,
 *   reviewNotes?: string|null,
 *   reviewStatus?: null|ReviewStatus|value-of<ReviewStatus>,
 *   reviewedAt?: \DateTimeInterface|null,
 *   supportedEncodings?: list<string>|null,
 *   supportedSampleRates?: list<int>|null,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class CommunitySttEngine implements BaseModel
{
    /** @use SdkModel<CommunitySttEngineShape> */
    use SdkModel;

    #[Required]
    public string $id;

    /**
     * The model used when a call names none: the `name` of one of `models`. Always present; with a single model, it is that model.
     */
    #[Required('default_model')]
    public string $defaultModel;

    /**
     * The models your engine offers, each with the languages it supports. A caller selects one by sending its `name` as `model` next to the engine's name; your engine receives it as the `model` connect parameter. At least one, up to 20; each `name` is 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit. A model's `supported_languages` is its own list: a model that lists none accepts any language. Models and their languages are reviewed with the engine: changing them requires re-approval. Sending `models` replaces the whole list.
     *
     * @var list<CommunitySttEngineModel> $models
     */
    #[Required(list: CommunitySttEngineModel::class)]
    public array $models;

    /**
     * The engine's unique name. Send it as the engine (for example the start of `model` on an assistant).
     */
    #[Required]
    public string $name;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * Whether the engine can serve traffic right now — independent of `visibility` and `review_status`. `draft`: not yet approved (new and awaiting its first review, rejected and awaiting a fix, or approved earlier and awaiting re-review after a review-sensitive change). `active`: serving traffic. `disabled`: owner-paused, reversible via `enable`. `suspended`: Telnyx-paused (an SLA or abuse action) — the owner cannot clear this by calling `enable`; Telnyx can reinstate it.
     *
     * @var value-of<CommunitySttEngineStatus> $status
     */
    #[Required(enum: CommunitySttEngineStatus::class)]
    public string $status;

    #[Required('user_id')]
    public string $userID;

    /**
     * `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
     *
     * @var value-of<CommunitySttEngineVisibility> $visibility
     */
    #[Required(enum: CommunitySttEngineVisibility::class)]
    public string $visibility;

    #[Required('websocket_url')]
    public string $websocketURL;

    #[Optional('connect_timeout_ms')]
    public ?int $connectTimeoutMs;

    #[Optional('contact_email', nullable: true)]
    public ?string $contactEmail;

    #[Optional('created_at', nullable: true)]
    public ?\DateTimeInterface $createdAt;

    #[Optional('data_retention_policy_url', nullable: true)]
    public ?string $dataRetentionPolicyURL;

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it.
     */
    #[Optional('documentation_url', nullable: true)]
    public ?string $documentationURL;

    #[Optional('fallback_engine', nullable: true)]
    public ?string $fallbackEngine;

    /**
     * An admin's note, set only alongside a `rejected` review decision.
     */
    #[Optional('review_notes', nullable: true)]
    public ?string $reviewNotes;

    /**
     * `pending`: submitted, awaiting an admin decision. `approved`: currently approved for its last-submitted configuration. `rejected`: the last submission was declined; see `review_notes`. `null`: never submitted, or a since-approved engine had a review-sensitive field change and needs re-approval.
     *
     * @var value-of<ReviewStatus>|null $reviewStatus
     */
    #[Optional('review_status', enum: ReviewStatus::class, nullable: true)]
    public ?string $reviewStatus;

    #[Optional('reviewed_at', nullable: true)]
    public ?\DateTimeInterface $reviewedAt;

    /** @var list<string>|null $supportedEncodings */
    #[Optional('supported_encodings', list: 'string', nullable: true)]
    public ?array $supportedEncodings;

    /** @var list<int>|null $supportedSampleRates */
    #[Optional('supported_sample_rates', list: 'int', nullable: true)]
    public ?array $supportedSampleRates;

    #[Optional('updated_at', nullable: true)]
    public ?\DateTimeInterface $updatedAt;

    /**
     * `new CommunitySttEngine()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CommunitySttEngine::with(
     *   id: ...,
     *   defaultModel: ...,
     *   models: ...,
     *   name: ...,
     *   organizationID: ...,
     *   status: ...,
     *   userID: ...,
     *   visibility: ...,
     *   websocketURL: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CommunitySttEngine)
     *   ->withID(...)
     *   ->withDefaultModel(...)
     *   ->withModels(...)
     *   ->withName(...)
     *   ->withOrganizationID(...)
     *   ->withStatus(...)
     *   ->withUserID(...)
     *   ->withVisibility(...)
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
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus> $status
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility> $visibility
     * @param Omitted|ReviewStatus|value-of<ReviewStatus>|null $reviewStatus
     * @param list<string>|Omitted|null $supportedEncodings
     * @param list<int>|Omitted|null $supportedSampleRates
     */
    public static function with(
        string $id,
        string $defaultModel,
        array $models,
        string $name,
        string $organizationID,
        CommunitySttEngineStatus|string $status,
        string $userID,
        CommunitySttEngineVisibility|string $visibility,
        string $websocketURL,
        string|Omitted|null $contactEmail = Omitted::VALUE,
        \DateTimeInterface|Omitted|null $createdAt = Omitted::VALUE,
        string|Omitted|null $dataRetentionPolicyURL = Omitted::VALUE,
        string|Omitted|null $documentationURL = Omitted::VALUE,
        string|Omitted|null $fallbackEngine = Omitted::VALUE,
        string|Omitted|null $reviewNotes = Omitted::VALUE,
        Omitted|ReviewStatus|string|null $reviewStatus = Omitted::VALUE,
        \DateTimeInterface|Omitted|null $reviewedAt = Omitted::VALUE,
        array|Omitted|null $supportedEncodings = Omitted::VALUE,
        array|Omitted|null $supportedSampleRates = Omitted::VALUE,
        \DateTimeInterface|Omitted|null $updatedAt = Omitted::VALUE,
        ?int $connectTimeoutMs = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['defaultModel'] = $defaultModel;
        $self['models'] = $models;
        $self['name'] = $name;
        $self['organizationID'] = $organizationID;
        $self['status'] = $status;
        $self['userID'] = $userID;
        $self['visibility'] = $visibility;
        $self['websocketURL'] = $websocketURL;

        null !== $connectTimeoutMs && $self['connectTimeoutMs'] = $connectTimeoutMs;
        Omitted::VALUE !== $contactEmail && $self['contactEmail'] = $contactEmail;
        Omitted::VALUE !== $createdAt && $self['createdAt'] = $createdAt;
        Omitted::VALUE !== $dataRetentionPolicyURL && $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;
        Omitted::VALUE !== $documentationURL && $self['documentationURL'] = $documentationURL;
        Omitted::VALUE !== $fallbackEngine && $self['fallbackEngine'] = $fallbackEngine;
        Omitted::VALUE !== $reviewNotes && $self['reviewNotes'] = $reviewNotes;
        Omitted::VALUE !== $reviewStatus && $self['reviewStatus'] = $reviewStatus;
        Omitted::VALUE !== $reviewedAt && $self['reviewedAt'] = $reviewedAt;
        Omitted::VALUE !== $supportedEncodings && $self['supportedEncodings'] = $supportedEncodings;
        Omitted::VALUE !== $supportedSampleRates && $self['supportedSampleRates'] = $supportedSampleRates;
        Omitted::VALUE !== $updatedAt && $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The model used when a call names none: the `name` of one of `models`. Always present; with a single model, it is that model.
     */
    public function withDefaultModel(string $defaultModel): self
    {
        $self = clone $this;
        $self['defaultModel'] = $defaultModel;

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
     * The engine's unique name. Send it as the engine (for example the start of `model` on an assistant).
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * Whether the engine can serve traffic right now — independent of `visibility` and `review_status`. `draft`: not yet approved (new and awaiting its first review, rejected and awaiting a fix, or approved earlier and awaiting re-review after a review-sensitive change). `active`: serving traffic. `disabled`: owner-paused, reversible via `enable`. `suspended`: Telnyx-paused (an SLA or abuse action) — the owner cannot clear this by calling `enable`; Telnyx can reinstate it.
     *
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus> $status
     */
    public function withStatus(CommunitySttEngineStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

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

    public function withWebsocketURL(string $websocketURL): self
    {
        $self = clone $this;
        $self['websocketURL'] = $websocketURL;

        return $self;
    }

    public function withConnectTimeoutMs(int $connectTimeoutMs): self
    {
        $self = clone $this;
        $self['connectTimeoutMs'] = $connectTimeoutMs;

        return $self;
    }

    public function withContactEmail(?string $contactEmail): self
    {
        $self = clone $this;
        $self['contactEmail'] = $contactEmail;

        return $self;
    }

    public function withCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withDataRetentionPolicyURL(
        ?string $dataRetentionPolicyURL
    ): self {
        $self = clone $this;
        $self['dataRetentionPolicyURL'] = $dataRetentionPolicyURL;

        return $self;
    }

    /**
     * An `https://` page where callers learn how to get a key for your engine and how to use it.
     */
    public function withDocumentationURL(?string $documentationURL): self
    {
        $self = clone $this;
        $self['documentationURL'] = $documentationURL;

        return $self;
    }

    public function withFallbackEngine(?string $fallbackEngine): self
    {
        $self = clone $this;
        $self['fallbackEngine'] = $fallbackEngine;

        return $self;
    }

    /**
     * An admin's note, set only alongside a `rejected` review decision.
     */
    public function withReviewNotes(?string $reviewNotes): self
    {
        $self = clone $this;
        $self['reviewNotes'] = $reviewNotes;

        return $self;
    }

    /**
     * `pending`: submitted, awaiting an admin decision. `approved`: currently approved for its last-submitted configuration. `rejected`: the last submission was declined; see `review_notes`. `null`: never submitted, or a since-approved engine had a review-sensitive field change and needs re-approval.
     *
     * @param ReviewStatus|value-of<ReviewStatus>|null $reviewStatus
     */
    public function withReviewStatus(
        ReviewStatus|string|null $reviewStatus
    ): self {
        $self = clone $this;
        $self['reviewStatus'] = $reviewStatus;

        return $self;
    }

    public function withReviewedAt(?\DateTimeInterface $reviewedAt): self
    {
        $self = clone $this;
        $self['reviewedAt'] = $reviewedAt;

        return $self;
    }

    /**
     * @param list<string>|null $supportedEncodings
     */
    public function withSupportedEncodings(?array $supportedEncodings): self
    {
        $self = clone $this;
        $self['supportedEncodings'] = $supportedEncodings;

        return $self;
    }

    /**
     * @param list<int>|null $supportedSampleRates
     */
    public function withSupportedSampleRates(?array $supportedSampleRates): self
    {
        $self = clone $this;
        $self['supportedSampleRates'] = $supportedSampleRates;

        return $self;
    }

    public function withUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
