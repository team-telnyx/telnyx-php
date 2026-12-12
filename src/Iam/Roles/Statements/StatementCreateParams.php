<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Roles\Statements\StatementCreateParams\Effect;

/**
 * Adds one statement to a role. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number_order.*`, or `*`. Every entry must match the catalog, and there is no upper limit on the number of entries. A role can hold both an allow and a deny, such as an allow of `number.*` and a deny of `number.delete`. A statement can also carry `conditions.ip`, a list of IPv4 or IPv6 addresses or CIDR ranges, and then applies only to requests from those addresses. A change applies to new requests within five seconds.
 *
 * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\Roles\StatementsService::create()
 *
 * @phpstan-import-type RoleStatementConditionsShape from \Telnyx\Iam\Roles\Statements\RoleStatementConditions
 *
 * @phpstan-type StatementCreateParamsShape = array{
 *   actions: list<string>,
 *   conditions?: null|RoleStatementConditions|RoleStatementConditionsShape,
 *   effect?: null|Effect|value-of<Effect>,
 * }
 */
final class StatementCreateParams implements BaseModel
{
    /** @use SdkModel<StatementCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    /**
     * Optional conditions. Without them, the statement applies to every request.
     */
    #[Optional]
    public ?RoleStatementConditions $conditions;

    /**
     * Whether the statement allows or denies its actions.
     *
     * @var value-of<Effect>|null $effect
     */
    #[Optional(enum: Effect::class)]
    public ?string $effect;

    /**
     * `new StatementCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StatementCreateParams::with(actions: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StatementCreateParams)->withActions(...)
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
     * @param RoleStatementConditions|RoleStatementConditionsShape|null $conditions
     * @param Effect|value-of<Effect>|null $effect
     */
    public static function with(
        array $actions,
        RoleStatementConditions|array|null $conditions = null,
        Effect|string|null $effect = null,
    ): self {
        $self = new self;

        $self['actions'] = $actions;

        null !== $conditions && $self['conditions'] = $conditions;
        null !== $effect && $self['effect'] = $effect;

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
     * Optional conditions. Without them, the statement applies to every request.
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
}
