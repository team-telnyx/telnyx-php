<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\SttIntegrations\SttIntegrationListParams\Page;

/**
 * List every community STT engine your organization has registered, at any status or visibility. Use `GET /stt_integrations/discoverable` instead to also see other organizations' public, active engines.
 *
 * @see Telnyx\Services\SttIntegrationsService::list()
 *
 * @phpstan-import-type PageShape from \Telnyx\SttIntegrations\SttIntegrationListParams\Page
 *
 * @phpstan-type SttIntegrationListParamsShape = array{
 *   page?: null|Page|PageShape,
 *   status?: null|CommunitySttEngineStatus|value-of<CommunitySttEngineStatus>,
 *   visibility?: null|CommunitySttEngineVisibility|value-of<CommunitySttEngineVisibility>,
 * }
 */
final class SttIntegrationListParams implements BaseModel
{
    /** @use SdkModel<SttIntegrationListParamsShape> */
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
