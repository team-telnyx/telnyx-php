<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamGetAccessLogsResponse\Data;
use Telnyx\Iam\IamGetAccessLogsResponse\Metadata;

/**
 * @phpstan-import-type DataShape from \Telnyx\Iam\IamGetAccessLogsResponse\Data
 * @phpstan-import-type MetadataShape from \Telnyx\Iam\IamGetAccessLogsResponse\Metadata
 *
 * @phpstan-type IamGetAccessLogsResponseShape = array{
 *   data: list<Data|DataShape>, metadata: Metadata|MetadataShape
 * }
 */
final class IamGetAccessLogsResponse implements BaseModel
{
    /** @use SdkModel<IamGetAccessLogsResponseShape> */
    use SdkModel;

    /** @var list<Data> $data */
    #[Required(list: Data::class)]
    public array $data;

    #[Required]
    public Metadata $metadata;

    /**
     * `new IamGetAccessLogsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamGetAccessLogsResponse::with(data: ..., metadata: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamGetAccessLogsResponse)->withData(...)->withMetadata(...)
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
     * @param Metadata|MetadataShape $metadata
     */
    public static function with(array $data, Metadata|array $metadata): self
    {
        $self = new self;

        $self['data'] = $data;
        $self['metadata'] = $metadata;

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
     * @param Metadata|MetadataShape $metadata
     */
    public function withMetadata(Metadata|array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }
}
