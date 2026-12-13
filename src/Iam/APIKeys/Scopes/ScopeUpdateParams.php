<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams\Effect;

/**
 * Replaces a scope statement's effect and actions. Both are required. A change applies to new requests within five seconds.
 *
 * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\APIKeys\ScopesService::update()
 *
 * @phpstan-type ScopeUpdateParamsShape = array{
 *   id: string, actions: list<string>, effect: Effect|value-of<Effect>
 * }
 */
final class ScopeUpdateParams implements BaseModel
{
    /** @use SdkModel<ScopeUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    /**
     * Whether the statement allows or denies its actions to the key.
     *
     * @var value-of<Effect> $effect
     */
    #[Required(enum: Effect::class)]
    public string $effect;

    /**
     * `new ScopeUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScopeUpdateParams::with(id: ..., actions: ..., effect: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScopeUpdateParams)->withID(...)->withActions(...)->withEffect(...)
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
    public static function with(
        string $id,
        array $actions,
        Effect|string $effect
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actions'] = $actions;
        $self['effect'] = $effect;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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
     * Whether the statement allows or denies its actions to the key.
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
