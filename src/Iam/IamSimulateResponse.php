<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamDecisionShape from \Telnyx\Iam\IamDecision
 *
 * @phpstan-type IamSimulateResponseShape = array{
 *   data: list<IamDecision|IamDecisionShape>
 * }
 */
final class IamSimulateResponse implements BaseModel
{
    /** @use SdkModel<IamSimulateResponseShape> */
    use SdkModel;

    /**
     * One decision per request, in the order of the requests.
     *
     * @var list<IamDecision> $data
     */
    #[Required(list: IamDecision::class)]
    public array $data;

    /**
     * `new IamSimulateResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamSimulateResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamSimulateResponse)->withData(...)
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
     * @param list<IamDecision|IamDecisionShape> $data
     */
    public static function with(array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * One decision per request, in the order of the requests.
     *
     * @param list<IamDecision|IamDecisionShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
