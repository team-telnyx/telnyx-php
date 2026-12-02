<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Conditions a request must meet for the statement to apply to it.
 *
 * @phpstan-type RoleStatementConditionsShape = array{ip?: list<string>|null}
 */
final class RoleStatementConditions implements BaseModel
{
    /** @use SdkModel<RoleStatementConditionsShape> */
    use SdkModel;

    /**
     * IPv4 or IPv6 addresses or CIDR ranges, such as `203.0.113.0/24`. The statement applies only to requests from one of them. A bare address is a single host. `null` means no IP condition.
     *
     * @var list<string>|null $ip
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $ip;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|Omitted|null $ip
     */
    public static function with(array|Omitted|null $ip = Omitted::VALUE): self
    {
        $self = new self;

        Omitted::VALUE !== $ip && $self['ip'] = $ip;

        return $self;
    }

    /**
     * IPv4 or IPv6 addresses or CIDR ranges, such as `203.0.113.0/24`. The statement applies only to requests from one of them. A bare address is a single host. `null` means no IP condition.
     *
     * @param list<string>|null $ip
     */
    public function withIP(?array $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }
}
