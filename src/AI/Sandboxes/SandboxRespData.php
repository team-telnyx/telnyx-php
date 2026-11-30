<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type SandboxShape from \Telnyx\AI\Sandboxes\Sandbox
 *
 * @phpstan-type SandboxRespDataShape = array{data: Sandbox|SandboxShape}
 */
final class SandboxRespData implements BaseModel
{
    /** @use SdkModel<SandboxRespDataShape> */
    use SdkModel;

    /**
     * A sandbox: one container image running in its own virtual machine. Terminated sandboxes stay readable for at least 30 days.
     */
    #[Required]
    public Sandbox $data;

    /**
     * `new SandboxRespData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SandboxRespData::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SandboxRespData)->withData(...)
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
     * @param Sandbox|SandboxShape $data
     */
    public static function with(Sandbox|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * A sandbox: one container image running in its own virtual machine. Terminated sandboxes stay readable for at least 30 days.
     *
     * @param Sandbox|SandboxShape $data
     */
    public function withData(Sandbox|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
