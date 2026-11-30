<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamRoleShape from \Telnyx\Iam\Roles\IamRole
 *
 * @phpstan-type IamRoleResponseShape = array{data: IamRole|IamRoleShape}
 */
final class IamRoleResponse implements BaseModel
{
    /** @use SdkModel<IamRoleResponseShape> */
    use SdkModel;

    #[Required]
    public IamRole $data;

    /**
     * `new IamRoleResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamRoleResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamRoleResponse)->withData(...)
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
     * @param IamRole|IamRoleShape $data
     */
    public static function with(IamRole|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamRole|IamRoleShape $data
     */
    public function withData(IamRole|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
