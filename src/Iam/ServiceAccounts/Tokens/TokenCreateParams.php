<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Creates a token for an active service account and returns its value in `token`. The value is shown only in this response, so store it when it is created. The workload sends it as `Authorization: Bearer <token>`. Once the organization has enabled IAM, the service account's roles decide each request it sends. A token without `expires_at` never expires.
 *
 * This endpoint takes an API key or a Mission Control Portal session, not an OAuth access token.
 *
 * Its action is `service_account_tokens.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\TokensService::create()
 *
 * @phpstan-type TokenCreateParamsShape = array{
 *   name: string, expiresAt?: \DateTimeInterface|null, tags?: list<string>|null
 * }
 */
final class TokenCreateParams implements BaseModel
{
    /** @use SdkModel<TokenCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The token's name, unique among the service account's tokens.
     */
    #[Required]
    public string $name;

    /**
     * When the token expires, in the future. Leave it out for a token that never expires. When IAM lifetime enforcement applies, creation requires an explicit expiry within service_account_token_rules.max_lifetime_days from creation. Existing tokens are not rewritten.
     */
    #[Optional('expires_at', nullable: true)]
    public ?\DateTimeInterface $expiresAt;

    /**
     * Up to 10 labels for grouping and filtering tokens, each up to 150 characters.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * `new TokenCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TokenCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TokenCreateParams)->withName(...)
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
        string $name,
        \DateTimeInterface|Omitted|null $expiresAt = Omitted::VALUE,
        ?array $tags = null,
    ): self {
        $self = new self;

        $self['name'] = $name;

        Omitted::VALUE !== $expiresAt && $self['expiresAt'] = $expiresAt;
        null !== $tags && $self['tags'] = $tags;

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
     * When the token expires, in the future. Leave it out for a token that never expires. When IAM lifetime enforcement applies, creation requires an explicit expiry within service_account_token_rules.max_lifetime_days from creation. Existing tokens are not rewritten.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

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
