<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type IamServiceAccountTokenRulesShape = array{
 *   maxLifetimeDays?: int|null
 * }
 */
final class IamServiceAccountTokenRules implements BaseModel
{
    /** @use SdkModel<IamServiceAccountTokenRulesShape> */
    use SdkModel;

    /**
     * Maximum lifetime in days from creation. Null clears the cap; omission preserves it. Requires an explicit expires_at when enforced.
     */
    #[Optional('max_lifetime_days', nullable: true)]
    public ?int $maxLifetimeDays;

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
        int|Omitted|null $maxLifetimeDays = Omitted::VALUE
    ): self {
        $self = new self;

        Omitted::VALUE !== $maxLifetimeDays && $self['maxLifetimeDays'] = $maxLifetimeDays;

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
}
