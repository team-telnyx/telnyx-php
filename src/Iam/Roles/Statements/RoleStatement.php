<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Roles\Statements\RoleStatement\Effect;
use Telnyx\Iam\Roles\Statements\RoleStatement\RecordType;

/**
 * @phpstan-import-type RoleStatementConditionsShape from \Telnyx\Iam\Roles\Statements\RoleStatementConditions
 *
 * @phpstan-type RoleStatementShape = array{
 *   id: string,
 *   actions: list<string>,
 *   conditions: RoleStatementConditions|RoleStatementConditionsShape,
 *   createdAt: \DateTimeInterface,
 *   effect: Effect|value-of<Effect>,
 *   recordType: RecordType|value-of<RecordType>,
 *   roleID: string,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class RoleStatement implements BaseModel
{
    /** @use SdkModel<RoleStatementShape> */
    use SdkModel;

    /**
     * The statement's ID.
     */
    #[Required]
    public string $id;

    /**
     * Action IDs, wildcards such as `number_order.*`, or `*`.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    /**
     * The statement's conditions. `ip` is `null` when the statement has no IP condition.
     */
    #[Required]
    public RoleStatementConditions $conditions;

    /**
     * When the statement was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Whether the statement allows or denies its actions.
     *
     * @var value-of<Effect> $effect
     */
    #[Required(enum: Effect::class)]
    public string $effect;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * The role the statement belongs to.
     */
    #[Required('role_id')]
    public string $roleID;

    /**
     * When the statement was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new RoleStatement()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RoleStatement::with(
     *   id: ...,
     *   actions: ...,
     *   conditions: ...,
     *   createdAt: ...,
     *   effect: ...,
     *   recordType: ...,
     *   roleID: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RoleStatement)
     *   ->withID(...)
     *   ->withActions(...)
     *   ->withConditions(...)
     *   ->withCreatedAt(...)
     *   ->withEffect(...)
     *   ->withRecordType(...)
     *   ->withRoleID(...)
     *   ->withUpdatedAt(...)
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
     * @param RoleStatementConditions|RoleStatementConditionsShape $conditions
     * @param Effect|value-of<Effect> $effect
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        array $actions,
        RoleStatementConditions|array $conditions,
        \DateTimeInterface $createdAt,
        Effect|string $effect,
        RecordType|string $recordType,
        string $roleID,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actions'] = $actions;
        $self['conditions'] = $conditions;
        $self['createdAt'] = $createdAt;
        $self['effect'] = $effect;
        $self['recordType'] = $recordType;
        $self['roleID'] = $roleID;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The statement's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Action IDs, wildcards such as `number_order.*`, or `*`.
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
     * The statement's conditions. `ip` is `null` when the statement has no IP condition.
     *
     * @param RoleStatementConditions|RoleStatementConditionsShape $conditions
     */
    public function withConditions(
        RoleStatementConditions|array $conditions
    ): self {
        $self = clone $this;
        $self['conditions'] = $conditions;

        return $self;
    }

    /**
     * When the statement was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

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

    /**
     * Identifies the type of the resource.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * The role the statement belongs to.
     */
    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * When the statement was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
