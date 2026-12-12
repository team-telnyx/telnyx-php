<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Changes a token's name, its tags, or both. A field left out keeps its value. The service account must be active.
 *
 * Its action is `service_account_tokens.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\TokensService::update()
 *
 * @phpstan-type TokenUpdateParamsShape = array{
 *   id: string, name?: string|null, tags?: list<string>|null
 * }
 */
final class TokenUpdateParams implements BaseModel
{
    /** @use SdkModel<TokenUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * The token's name, unique among the service account's tokens.
     */
    #[Optional]
    public ?string $name;

    /**
     * Up to 10 labels for grouping and filtering tokens, each up to 150 characters.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * `new TokenUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TokenUpdateParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TokenUpdateParams)->withID(...)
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
     * @param list<string>|null $tags
     */
    public static function with(
        string $id,
        ?string $name = null,
        ?array $tags = null
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $name && $self['name'] = $name;
        null !== $tags && $self['tags'] = $tags;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The token's name, unique among the service account's tokens.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Up to 10 labels for grouping and filtering tokens, each up to 150 characters.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }
}
