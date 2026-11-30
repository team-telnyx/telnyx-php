<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamDecisionShape from \Telnyx\Iam\IamDecision
 *
 * @phpstan-type IamExplainResponseShape = array{
 *   data: IamDecision|IamDecisionShape
 * }
 */
final class IamExplainResponse implements BaseModel
{
    /** @use SdkModel<IamExplainResponseShape> */
    use SdkModel;

    #[Required]
    public IamDecision $data;

    /**
     * `new IamExplainResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamExplainResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamExplainResponse)->withData(...)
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
     * @param IamDecision|IamDecisionShape $data
     */
    public static function with(IamDecision|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamDecision|IamDecisionShape $data
     */
    public function withData(IamDecision|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
