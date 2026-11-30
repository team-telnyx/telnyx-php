<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamServiceAccountShape from \Telnyx\Iam\ServiceAccounts\IamServiceAccount
 *
 * @phpstan-type IamServiceAccountResponseShape = array{
 *   data: IamServiceAccount|IamServiceAccountShape
 * }
 */
final class IamServiceAccountResponse implements BaseModel
{
    /** @use SdkModel<IamServiceAccountResponseShape> */
    use SdkModel;

    #[Required]
    public IamServiceAccount $data;

    /**
     * `new IamServiceAccountResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamServiceAccountResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamServiceAccountResponse)->withData(...)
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
     * @param IamServiceAccount|IamServiceAccountShape $data
     */
    public static function with(IamServiceAccount|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamServiceAccount|IamServiceAccountShape $data
     */
    public function withData(IamServiceAccount|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
