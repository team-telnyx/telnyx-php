<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataShape from \Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data
 *
 * @phpstan-type SandboxGetMetricsResponseShape = array{data: Data|DataShape}
 */
final class SandboxGetMetricsResponse implements BaseModel
{
    /** @use SdkModel<SandboxGetMetricsResponseShape> */
    use SdkModel;

    /**
     * Latest values plus the per-minute series for the requested range.
     */
    #[Required]
    public Data $data;

    /**
     * `new SandboxGetMetricsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SandboxGetMetricsResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SandboxGetMetricsResponse)->withData(...)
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
     * @param Data|DataShape $data
     */
    public static function with(Data|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * Latest values plus the per-minute series for the requested range.
     *
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
