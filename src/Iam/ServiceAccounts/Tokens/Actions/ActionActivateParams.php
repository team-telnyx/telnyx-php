<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Sets a token to `active`. The service account must be active. A token authenticates while it is `active`, its service account is `active`, and it has not expired.
 *
 * Its action is `service_account_tokens.activate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\Tokens\ActionsService::activate()
 *
 * @phpstan-type ActionActivateParamsShape = array{id: string}
 */
final class ActionActivateParams implements BaseModel
{
    /** @use SdkModel<ActionActivateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * `new ActionActivateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionActivateParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionActivateParams)->withID(...)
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
