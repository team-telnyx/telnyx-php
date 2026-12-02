<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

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
 * @phpstan-type StatementUpdateParamsShape = array{
 *   actions: list<string>, effect: Effect|value-of<Effect>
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
     */
    public static function with(array $actions, Effect|string $effect): self
    {
        $self = new self;

        $self['actions'] = $actions;
        $self['effect'] = $effect;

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
}
