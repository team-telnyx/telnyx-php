<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope\Effect;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope\RecordType;

/**
 * @phpstan-type APIKeyScopeShape = array{
 *   id: string,
 *   actions: list<string>,
 *   apiKeyID: string,
 *   createdAt: \DateTimeInterface,
 *   effect: Effect|value-of<Effect>,
 *   recordType: RecordType|value-of<RecordType>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class APIKeyScope implements BaseModel
{
    /** @use SdkModel<APIKeyScopeShape> */
    use SdkModel;

    /**
     * The scope statement's ID.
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
     * The API key the statement narrows.
     */
    #[Required('api_key_id')]
    public string $apiKeyID;

    /**
     * When the statement was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Whether the statement allows or denies its actions to the key.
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
     * When the statement was last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new APIKeyScope()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * APIKeyScope::with(
     *   id: ...,
     *   actions: ...,
     *   apiKeyID: ...,
     *   createdAt: ...,
     *   effect: ...,
     *   recordType: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new APIKeyScope)
     *   ->withID(...)
     *   ->withActions(...)
     *   ->withAPIKeyID(...)
     *   ->withCreatedAt(...)
     *   ->withEffect(...)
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
     * @param Effect|value-of<Effect> $effect
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        array $actions,
        string $apiKeyID,
        \DateTimeInterface $createdAt,
        Effect|string $effect,
        RecordType|string $recordType,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actions'] = $actions;
        $self['apiKeyID'] = $apiKeyID;
        $self['createdAt'] = $createdAt;
        $self['effect'] = $effect;
        $self['recordType'] = $recordType;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The scope statement's ID.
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
     * The API key the statement narrows.
     */
    public function withAPIKeyID(string $apiKeyID): self
    {
        $self = clone $this;
        $self['apiKeyID'] = $apiKeyID;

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
