<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\SttIntegrations\SttIntegrationGetDiscoverableResponse\Data
 * @phpstan-import-type CommunitySttEngineListMetaShape from \Telnyx\SttIntegrations\CommunitySttEngineListMeta
 *
 * @phpstan-type SttIntegrationGetDiscoverableResponseShape = array{
 *   data: list<Data|DataShape>,
 *   meta: CommunitySttEngineListMeta|CommunitySttEngineListMetaShape,
 * }
 */
final class SttIntegrationGetDiscoverableResponse implements BaseModel
{
    /** @use SdkModel<SttIntegrationGetDiscoverableResponseShape> */
    use SdkModel;

    /** @var list<Data> $data */
    #[Required(list: Data::class)]
    public array $data;

    #[Required]
    public CommunitySttEngineListMeta $meta;

    /**
     * `new SttIntegrationGetDiscoverableResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SttIntegrationGetDiscoverableResponse::with(data: ..., meta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SttIntegrationGetDiscoverableResponse)->withData(...)->withMeta(...)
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
     * @param list<Data|DataShape> $data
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
     * @param list<Data|DataShape> $data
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
