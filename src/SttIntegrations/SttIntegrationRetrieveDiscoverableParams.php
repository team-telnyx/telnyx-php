<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page;

/**
 * List every engine you own (any status or visibility), plus every other organization's engine that is `visibility: public` and `status: active`. Each entry is redacted to the fields needed to reference the engine — no owner identifiers, contact details or review-workflow detail, even for your own rows. A row with `status: active` can be used: set `transcription.model` to the row's `name`, or to `<name>/<model>` for one of its models, and `transcription.api_key_ref` to your own key for the engine (see its `documentation_url`). Your own `draft` engine can be tried by your organization only; your `disabled` and `suspended` engines are listed too, but cannot serve traffic. Using another organization's engine sends your callers' audio to the publisher's server, so check its `data_retention_policy_url` first. The publisher can withdraw a public engine at any time (by making it private, disabling or deleting it), after which calls that name it stop transcribing with it.
 *
 * @see Telnyx\Services\SttIntegrationsService::retrieveDiscoverable()
 *
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationRetrieveDiscoverableParams\Page
 *
 * @phpstan-type SttIntegrationRetrieveDiscoverableParamsShape = array{
 *   page?: null|Page|PageShape,
 *   status?: null|CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>,
 *   visibility?: null|CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
 * }
 */
final class SttIntegrationRetrieveDiscoverableParams implements BaseModel
{
    /** @use SdkModel<SttIntegrationRetrieveDiscoverableParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Consolidated page parameter (deepObject style). Originally: page[size], page[number].
     */
    #[Optional]
    public ?Page $page;

    /**
     * Filter by status.
     *
     * @var value-of<CommunitySttEngineStatus>|null $status
     */
    #[Optional(enum: CommunitySttEngineStatus::class)]
    public ?string $status;

    /**
     * Filter by visibility.
     *
     * @var value-of<CommunitySttEngineVisibility>|null $visibility
     */
    #[Optional(enum: CommunitySttEngineVisibility::class)]
    public ?string $visibility;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Page|PageShape|null $page
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>|null $status
     * @param CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>|null $visibility
     */
    public static function with(
        Page|array|null $page = null,
        CommunitySttEngineStatus|string|null $status = null,
        CommunitySttEngineVisibility|string|null $visibility = null,
    ): self {
        $self = new self;

        null !== $page && $self['page'] = $page;
        null !== $status && $self['status'] = $status;
        null !== $visibility && $self['visibility'] = $visibility;

        return $self;
    }

    /**
     * Consolidated page parameter (deepObject style). Originally: page[size], page[number].
     *
     * @param Page|PageShape $page
     */
    public function withPage(Page|array $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * Filter by status.
     *
     * @param CommunitySttEngineStatus|value-of<CommunitySttEngineStatus> $status
     */
    public function withStatus(CommunitySttEngineStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Filter by visibility.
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
