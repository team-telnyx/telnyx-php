<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams\Effect;

/**
 * Adds one scope statement to an API key of any user of the organization, the owner's own keys included. A scope narrows what the key may do and never adds to it. A request with the key needs an allow from the user's roles and an allow from the scope, and a deny in the scope refuses its actions. For the organization owner, who holds no roles, the scope alone narrows the key.
 *
 * A scope statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number_order.*`, or `*`. Scopes apply only while the organization has enabled IAM. While IAM is disabled, a scoped key does whatever its user may do. A change applies to new requests within five seconds.
 *
 * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\APIKeys\ScopesService::create()
 *
 * @phpstan-type ScopeCreateParamsShape = array{
 *   actions: list<string>, effect?: null|Effect|value-of<Effect>
 * }
 */
final class ScopeCreateParams implements BaseModel
{
    /** @use SdkModel<ScopeCreateParamsShape> */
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
     * Whether the statement allows or denies its actions to the key.
     *
     * @var value-of<Effect>|null $effect
     */
    #[Optional(enum: Effect::class)]
    public ?string $effect;

    /**
     * `new ScopeCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScopeCreateParams::with(actions: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScopeCreateParams)->withActions(...)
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
     * @param Effect|value-of<Effect>|null $effect
     */
    public static function with(
        array $actions,
        Effect|string|null $effect = null
    ): self {
        $self = new self;

        $self['actions'] = $actions;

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
