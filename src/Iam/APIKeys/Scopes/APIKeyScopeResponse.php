<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type APIKeyScopeShape from \Telnyx\Iam\APIKeys\Scopes\APIKeyScope
 *
 * @phpstan-type APIKeyScopeResponseShape = array{
 *   data: APIKeyScope|APIKeyScopeShape
 * }
 */
final class APIKeyScopeResponse implements BaseModel
{
    /** @use SdkModel<APIKeyScopeResponseShape> */
    use SdkModel;

    #[Required]
    public APIKeyScope $data;

    /**
     * `new APIKeyScopeResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * APIKeyScopeResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new APIKeyScopeResponse)->withData(...)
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
     * @param APIKeyScope|APIKeyScopeShape $data
     */
    public static function with(APIKeyScope|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param APIKeyScope|APIKeyScopeShape $data
     */
    public function withData(APIKeyScope|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
