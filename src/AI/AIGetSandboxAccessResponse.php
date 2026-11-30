<?php

declare(strict_types=1);

namespace Telnyx\AI;

use Telnyx\AI\AIGetSandboxAccessResponse\Data;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataShape from \Telnyx\AI\AIGetSandboxAccessResponse\Data
 *
 * @phpstan-type AIGetSandboxAccessResponseShape = array{data: Data|DataShape}
 */
final class AIGetSandboxAccessResponse implements BaseModel
{
    /** @use SdkModel<AIGetSandboxAccessResponseShape> */
    use SdkModel;

    /**
     * Whether Sandboxes is enabled for your organization.
     */
    #[Required]
    public Data $data;

    /**
     * `new AIGetSandboxAccessResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AIGetSandboxAccessResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AIGetSandboxAccessResponse)->withData(...)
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
     * Whether Sandboxes is enabled for your organization.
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
