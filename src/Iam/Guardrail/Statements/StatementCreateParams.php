<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams\Effect;

/**
 * Adds one statement to the organization's guardrail. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number.*`, or `*`. Every entry must match the catalog. Start with an allow of `*` and add denies.
 *
 * While the organization has enabled IAM, every request in it must pass the guardrail, the organization owner's included: a guardrail statement must allow the request's action, and none may deny it. The seven actions a signed-in user always keeps are exempt, except for the owner. An organization without statements has no guardrail. The guardrail only takes away: it never allows more than roles and API key scopes allow. A request sent into a managed organization with `X-Managed-Account-Id` must pass the managed organization's guardrail instead of the sender's own, when the managed organization has enabled IAM, whether or not the sender's organization has. The sender's own guardrail still decides `managed_account.impersonate`.
 *
 * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
 *
 * Its action is `iam_guardrail.update`.
 *
 * @see Telnyx\Services\Iam\Guardrail\StatementsService::create()
 *
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
 *
 * @phpstan-type StatementCreateParamsShape = array{
 *   actions: list<string>,
 *   conditions?: null|GuardrailStatementConditions|GuardrailStatementConditionsShape,
 *   effect?: null|Effect|value-of<Effect>,
 * }
 */
final class StatementCreateParams implements BaseModel
{
    /** @use SdkModel<StatementCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number.*`, which covers every action ID that starts with `number.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    #[Optional]
    public ?GuardrailStatementConditions $conditions;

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
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape|null $conditions
     * @param Effect|value-of<Effect>|null $effect
     */
    public static function with(
        array $actions,
        GuardrailStatementConditions|array|null $conditions = null,
        Effect|string|null $effect = null,
    ): self {
        $self = new self;

        $self['actions'] = $actions;

        null !== $conditions && $self['conditions'] = $conditions;
        null !== $effect && $self['effect'] = $effect;

        return $self;
    }

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number.*`, which covers every action ID that starts with `number.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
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
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions
     */
    public function withConditions(
        GuardrailStatementConditions|array $conditions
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
