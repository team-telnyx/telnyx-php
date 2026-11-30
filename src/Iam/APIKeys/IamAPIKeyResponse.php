<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamAPIKeyShape from \Telnyx\Iam\APIKeys\IamAPIKey
 *
 * @phpstan-type IamAPIKeyResponseShape = array{data: IamAPIKey|IamAPIKeyShape}
 */
final class IamAPIKeyResponse implements BaseModel
{
    /** @use SdkModel<IamAPIKeyResponseShape> */
    use SdkModel;

    #[Required]
    public IamAPIKey $data;

    /**
     * `new IamAPIKeyResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamAPIKeyResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamAPIKeyResponse)->withData(...)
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
     * @param IamAPIKey|IamAPIKeyShape $data
     */
    public static function with(IamAPIKey|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamAPIKey|IamAPIKeyShape $data
     */
    public function withData(IamAPIKey|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
