<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deletes one scope statement. A key left without scope statements is no longer narrowed.
 *
 * Only the organization owner can call this endpoint. Its action is `organization_api_keys.update`. Other users and service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\APIKeys\ScopesService::delete()
 *
 * @phpstan-type ScopeDeleteParamsShape = array{id: string}
 */
final class ScopeDeleteParams implements BaseModel
{
    /** @use SdkModel<ScopeDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * `new ScopeDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScopeDeleteParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScopeDeleteParams)->withID(...)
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
     */
    public static function with(string $id): self
    {
        $self = new self;

        $self['id'] = $id;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }
}
