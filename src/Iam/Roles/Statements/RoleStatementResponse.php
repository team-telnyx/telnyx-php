<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type RoleStatementShape from \Telnyx\Iam\Roles\Statements\RoleStatement
 *
 * @phpstan-type RoleStatementResponseShape = array{
 *   data: RoleStatement|RoleStatementShape
 * }
 */
final class RoleStatementResponse implements BaseModel
{
    /** @use SdkModel<RoleStatementResponseShape> */
    use SdkModel;

    #[Required]
    public RoleStatement $data;

    /**
     * `new RoleStatementResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RoleStatementResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RoleStatementResponse)->withData(...)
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
     * @param RoleStatement|RoleStatementShape $data
     */
    public static function with(RoleStatement|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param RoleStatement|RoleStatementShape $data
     */
    public function withData(RoleStatement|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
