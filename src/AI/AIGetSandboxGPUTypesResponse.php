<?php

declare(strict_types=1);

namespace Telnyx\AI;

use Telnyx\AI\AIGetSandboxGPUTypesResponse\Data;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataShape from \Telnyx\AI\AIGetSandboxGPUTypesResponse\Data
 * @phpstan-import-type SandboxesMetaShape from \Telnyx\AI\SandboxesMeta
 *
 * @phpstan-type AIGetSandboxGPUTypesResponseShape = array{
 *   data: list<Data|DataShape>, meta: SandboxesMeta|SandboxesMetaShape
 * }
 */
final class AIGetSandboxGPUTypesResponse implements BaseModel
{
    /** @use SdkModel<AIGetSandboxGPUTypesResponseShape> */
    use SdkModel;

    /** @var list<Data> $data */
    #[Required(list: Data::class)]
    public array $data;

    /**
     * Pagination metadata for page-number lists (`page[number]` / `page[size]`).
     */
    #[Required]
    public SandboxesMeta $meta;

    /**
     * `new AIGetSandboxGPUTypesResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AIGetSandboxGPUTypesResponse::with(data: ..., meta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AIGetSandboxGPUTypesResponse)->withData(...)->withMeta(...)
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
     * @param SandboxesMeta|SandboxesMetaShape $meta
     */
    public static function with(array $data, SandboxesMeta|array $meta): self
    {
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
     * Pagination metadata for page-number lists (`page[number]` / `page[size]`).
     *
     * @param SandboxesMeta|SandboxesMetaShape $meta
     */
    public function withMeta(SandboxesMeta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
