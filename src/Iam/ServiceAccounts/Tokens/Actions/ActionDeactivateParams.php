<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Sets a token to `inactive`, so it stops authenticating until it is activated again. The service account must be active. To stop every token of a service account at once, disable the service account.
 *
 * Its action is `service_account_tokens.deactivate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\Tokens\ActionsService::deactivate()
 *
 * @phpstan-type ActionDeactivateParamsShape = array{id: string}
 */
final class ActionDeactivateParams implements BaseModel
{
    /** @use SdkModel<ActionDeactivateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * `new ActionDeactivateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionDeactivateParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionDeactivateParams)->withID(...)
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
