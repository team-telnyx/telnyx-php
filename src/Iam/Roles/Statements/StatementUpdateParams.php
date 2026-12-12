<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect;

/**
 * Replaces a statement's effect, actions, and conditions. `effect` and `actions` are required, and leaving out `conditions` clears them. A change applies to new requests within five seconds.
 *
 * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\Roles\StatementsService::update()
 *
 * @phpstan-import-type RoleStatementConditionsShape from \Telnyx\Iam\Roles\Statements\RoleStatementConditions
 *
 * @phpstan-type StatementUpdateParamsShape = array{
 *   roleID: string,
 *   actions: list<string>,
 *   effect: Effect|value-of<Effect>,
 *   conditions?: null|RoleStatementConditions|RoleStatementConditionsShape,
 * }
 */
final class StatementUpdateParams implements BaseModel
{
    /** @use SdkModel<StatementUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $roleID;

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    /**
     * Whether the statement allows or denies its actions.
     *
     * @var value-of<Effect> $effect
     */
    #[Required(enum: Effect::class)]
    public string $effect;

    /**
     * Optional conditions. Leaving them out clears the statement's conditions.
     */
    #[Optional]
    public ?RoleStatementConditions $conditions;

    /**
     * `new StatementUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StatementUpdateParams::with(roleID: ..., actions: ..., effect: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StatementUpdateParams)->withRoleID(...)->withActions(...)->withEffect(...)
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
     * @param list<string> $actions
     * @param Effect|value-of<Effect> $effect
     * @param RoleStatementConditions|RoleStatementConditionsShape|null $conditions
     */
    public static function with(
        string $roleID,
        array $actions,
        Effect|string $effect,
        RoleStatementConditions|array|null $conditions = null,
    ): self {
        $self = new self;

        $self['roleID'] = $roleID;
        $self['actions'] = $actions;
        $self['effect'] = $effect;

        null !== $conditions && $self['conditions'] = $conditions;

        return $self;
    }

    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     *
     * @param list<string> $actions
     */
    public function withActions(array $actions): self
    {
        $self = clone $this;
        $self['actions'] = $actions;

        return $self;
    }

    /**
     * Whether the statement allows or denies its actions.
     *
     * @param Effect|value-of<Effect> $effect
     */
    public function withEffect(Effect|string $effect): self
    {
        $self = clone $this;
        $self['effect'] = $effect;

        return $self;
    }

    /**
     * Optional conditions. Leaving them out clears the statement's conditions.
     *
     * @param RoleStatementConditions|RoleStatementConditionsShape $conditions
     */
    public function withConditions(
        RoleStatementConditions|array $conditions
    ): self {
        $self = clone $this;
        $self['conditions'] = $conditions;

        return $self;
    }
}
