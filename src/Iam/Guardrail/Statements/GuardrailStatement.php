<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement\Effect;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement\RecordType;

/**
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
 *
 * @phpstan-type GuardrailStatementShape = array{
 *   id: string,
 *   actions: list<string>,
 *   conditions: GuardrailStatementConditions|GuardrailStatementConditionsShape,
 *   createdAt: \DateTimeInterface,
 *   effect: Effect|value-of<Effect>,
 *   organizationID: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class GuardrailStatement implements BaseModel
{
    /** @use SdkModel<GuardrailStatementShape> */
    use SdkModel;

    /**
     * The guardrail statement's ID.
     */
    #[Required]
    public string $id;

    /**
     * Action IDs, wildcards such as `number.*`, or `*`.
     *
     * @var list<string> $actions
     */
    #[Required(list: 'string')]
    public array $actions;

    #[Required]
    public GuardrailStatementConditions $conditions;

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
     * The organization the guardrail belongs to.
     */
    #[Required('organization_id')]
    public string $organizationID;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * When the statement was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new GuardrailStatement()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GuardrailStatement::with(
     *   id: ...,
     *   actions: ...,
     *   conditions: ...,
     *   createdAt: ...,
     *   effect: ...,
     *   organizationID: ...,
     *   recordType: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GuardrailStatement)
     *   ->withID(...)
     *   ->withActions(...)
     *   ->withConditions(...)
     *   ->withCreatedAt(...)
     *   ->withEffect(...)
     *   ->withOrganizationID(...)
     *   ->withRecordType(...)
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
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions
     * @param Effect|value-of<Effect> $effect
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        array $actions,
        GuardrailStatementConditions|array $conditions,
        \DateTimeInterface $createdAt,
        Effect|string $effect,
        string $organizationID,
        RecordType|string $recordType,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actions'] = $actions;
        $self['conditions'] = $conditions;
        $self['createdAt'] = $createdAt;
        $self['effect'] = $effect;
        $self['organizationID'] = $organizationID;
        $self['recordType'] = $recordType;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The guardrail statement's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Action IDs, wildcards such as `number.*`, or `*`.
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
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions
     */
    public function withConditions(
        GuardrailStatementConditions|array $conditions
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
     * The organization the guardrail belongs to.
     */
    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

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
     * When the statement was last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
