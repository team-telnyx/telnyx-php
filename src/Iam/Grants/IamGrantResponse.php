<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamGrantShape from \Telnyx\Iam\Grants\IamGrant
 *
 * @phpstan-type IamGrantResponseShape = array{data: IamGrant|IamGrantShape}
 */
final class IamGrantResponse implements BaseModel
{
    /** @use SdkModel<IamGrantResponseShape> */
    use SdkModel;

    #[Required]
    public IamGrant $data;

    /**
     * `new IamGrantResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamGrantResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamGrantResponse)->withData(...)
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
     * @param IamGrant|IamGrantShape $data
     */
    public static function with(IamGrant|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamGrant|IamGrantShape $data
     */
    public function withData(IamGrant|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
