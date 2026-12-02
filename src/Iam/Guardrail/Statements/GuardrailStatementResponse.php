<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type GuardrailStatementShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatement
 *
 * @phpstan-type GuardrailStatementResponseShape = array{
 *   data: GuardrailStatement|GuardrailStatementShape
 * }
 */
final class GuardrailStatementResponse implements BaseModel
{
    /** @use SdkModel<GuardrailStatementResponseShape> */
    use SdkModel;

    #[Required]
    public GuardrailStatement $data;

    /**
     * `new GuardrailStatementResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GuardrailStatementResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GuardrailStatementResponse)->withData(...)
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
     * @param GuardrailStatement|GuardrailStatementShape $data
     */
    public static function with(GuardrailStatement|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param GuardrailStatement|GuardrailStatementShape $data
     */
    public function withData(GuardrailStatement|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
