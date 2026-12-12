<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type IamV2APIKeyRulesShape = array{
 *   maxLifetimeDays?: int|null, requireScope?: bool|null
 * }
 */
final class IamV2APIKeyRules implements BaseModel
{
    /** @use SdkModel<IamV2APIKeyRulesShape> */
    use SdkModel;

    /**
     * Maximum lifetime in days from creation. Null clears the cap; omission preserves it. Requires an explicit expires_at when enforced.
     */
    #[Optional('max_lifetime_days', nullable: true)]
    public ?int $maxLifetimeDays;

    /**
     * Require an explicit scope when using an API key, including on IAM-exempt requests.
     */
    #[Optional('require_scope')]
    public ?bool $requireScope;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        int|Omitted|null $maxLifetimeDays = Omitted::VALUE,
        ?bool $requireScope = null,
    ): self {
        $self = new self;

        Omitted::VALUE !== $maxLifetimeDays && $self['maxLifetimeDays'] = $maxLifetimeDays;
        null !== $requireScope && $self['requireScope'] = $requireScope;

        return $self;
    }

    /**
     * Maximum lifetime in days from creation. Null clears the cap; omission preserves it. Requires an explicit expires_at when enforced.
     */
    public function withMaxLifetimeDays(?int $maxLifetimeDays): self
    {
        $self = clone $this;
        $self['maxLifetimeDays'] = $maxLifetimeDays;

        return $self;
    }

    /**
     * Require an explicit scope when using an API key, including on IAM-exempt requests.
     */
    public function withRequireScope(bool $requireScope): self
    {
        $self = clone $this;
        $self['requireScope'] = $requireScope;

        return $self;
    }
}
