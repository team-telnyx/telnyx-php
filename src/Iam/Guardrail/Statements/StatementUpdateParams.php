<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Guardrail\Statements\StatementUpdateParams\Effect;

/**
 * Replaces a guardrail statement's effect and actions. Both are required.
 *
 * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
 *
 * Its action is `iam_guardrail.update`.
 *
 * @see Telnyx\Services\Iam\Guardrail\StatementsService::update()
 *
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
 *
 * @phpstan-type StatementUpdateParamsShape = array{
 *   actions: list<string>,
 *   effect: Effect|value-of<Effect>,
 *   conditions?: null|GuardrailStatementConditions|GuardrailStatementConditionsShape,
 * }
 */
final class StatementUpdateParams implements BaseModel
{
    /** @use SdkModel<StatementUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number.*`, which covers every action ID that starts with `number.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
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
     * Omitting conditions or auth_methods on replacement clears the existing condition. Null conditions are invalid.
     */
    #[Optional]
    public ?GuardrailStatementConditions $conditions;

    /**
     * `new StatementUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StatementUpdateParams::with(actions: ..., effect: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StatementUpdateParams)->withActions(...)->withEffect(...)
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
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape|null $conditions
     */
    public static function with(
        array $actions,
        Effect|string $effect,
        GuardrailStatementConditions|array|null $conditions = null,
    ): self {
        $self = new self;

        $self['actions'] = $actions;
        $self['effect'] = $effect;

        null !== $conditions && $self['conditions'] = $conditions;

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
     * Omitting conditions or auth_methods on replacement clears the existing condition. Null conditions are invalid.
     *
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions
     */
    public function withConditions(
        GuardrailStatementConditions|array $conditions
    ): self {
        $self = clone $this;
        $self['conditions'] = $conditions;

        return $self;
    }
}
