<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ExecShape from \Telnyx\AI\Sandboxes\Execs\Exec
 *
 * @phpstan-type ExecRespDataShape = array{data: Exec|ExecShape}
 */
final class ExecRespData implements BaseModel
{
    /** @use SdkModel<ExecRespDataShape> */
    use SdkModel;

    /**
     * A process started in a sandbox. It keeps running when clients disconnect. Execs live as long as their sandbox.
     */
    #[Required]
    public Exec $data;

    /**
     * `new ExecRespData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ExecRespData::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ExecRespData)->withData(...)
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
     * @param Exec|ExecShape $data
     */
    public static function with(Exec|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * A process started in a sandbox. It keeps running when clients disconnect. Execs live as long as their sandbox.
     *
     * @param Exec|ExecShape $data
     */
    public function withData(Exec|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
