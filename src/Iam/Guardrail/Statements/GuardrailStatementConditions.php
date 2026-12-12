<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions\AuthMethod;

/**
 * @phpstan-type GuardrailStatementConditionsShape = array{
 *   authMethods?: list<AuthMethod|value-of<AuthMethod>>|null
 * }
 */
final class GuardrailStatementConditions implements BaseModel
{
    /** @use SdkModel<GuardrailStatementConditionsShape> */
    use SdkModel;

    /**
     * Methods matching the statement. Null or omission means unconditional; unknown condition fields are ignored.
     *
     * @var list<value-of<AuthMethod>>|null $authMethods
     */
    #[Optional('auth_methods', list: AuthMethod::class, nullable: true)]
    public ?array $authMethods;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<AuthMethod|value-of<AuthMethod>>|Omitted|null $authMethods
     */
    public static function with(
        array|Omitted|null $authMethods = Omitted::VALUE
    ): self {
        $self = new self;

        Omitted::VALUE !== $authMethods && $self['authMethods'] = $authMethods;

        return $self;
    }

    /**
     * Methods matching the statement. Null or omission means unconditional; unknown condition fields are ignored.
     *
     * @param list<AuthMethod|value-of<AuthMethod>>|null $authMethods
     */
    public function withAuthMethods(?array $authMethods): self
    {
        $self = clone $this;
        $self['authMethods'] = $authMethods;

        return $self;
    }
}
