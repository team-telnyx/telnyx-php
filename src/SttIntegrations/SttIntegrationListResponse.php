<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type CommunitySttEngineShape from \Telnyx\SttIntegrations\CommunitySttEngine
 * @phpstan-import-type CommunitySttEngineListMetaShape from \Telnyx\SttIntegrations\CommunitySttEngineListMeta
 *
 * @phpstan-type SttIntegrationListResponseShape = array{
 *   data: list<CommunitySttEngine|CommunitySttEngineShape>,
 *   meta: CommunitySttEngineListMeta|CommunitySttEngineListMetaShape,
 * }
 */
final class SttIntegrationListResponse implements BaseModel
{
    /** @use SdkModel<SttIntegrationListResponseShape> */
    use SdkModel;

    /** @var list<CommunitySttEngine> $data */
    #[Required(list: CommunitySttEngine::class)]
    public array $data;

    #[Required]
    public CommunitySttEngineListMeta $meta;

    /**
     * `new SttIntegrationListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SttIntegrationListResponse::with(data: ..., meta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SttIntegrationListResponse)->withData(...)->withMeta(...)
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
     * @param list<CommunitySttEngine|CommunitySttEngineShape> $data
     * @param CommunitySttEngineListMeta|CommunitySttEngineListMetaShape $meta
     */
    public static function with(
        array $data,
        CommunitySttEngineListMeta|array $meta
    ): self {
        $self = new self;

        $self['data'] = $data;
        $self['meta'] = $meta;

        return $self;
    }

    /**
     * @param list<CommunitySttEngine|CommunitySttEngineShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param CommunitySttEngineListMeta|CommunitySttEngineListMetaShape $meta
     */
    public function withMeta(CommunitySttEngineListMeta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
