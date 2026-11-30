<?php

declare(strict_types=1);

namespace Telnyx\Iam\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamActionShape from \Telnyx\Iam\Actions\IamAction
 *
 * @phpstan-type ActionGetResponseShape = array{data: IamAction|IamActionShape}
 */
final class ActionGetResponse implements BaseModel
{
    /** @use SdkModel<ActionGetResponseShape> */
    use SdkModel;

    #[Required]
    public IamAction $data;

    /**
     * `new ActionGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionGetResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionGetResponse)->withData(...)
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
     * @param IamAction|IamActionShape $data
     */
    public static function with(IamAction|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamAction|IamActionShape $data
     */
    public function withData(IamAction|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
