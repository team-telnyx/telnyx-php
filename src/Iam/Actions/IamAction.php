<?php

declare(strict_types=1);

namespace Telnyx\Iam\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Actions\IamAction\Endpoint;
use Telnyx\Iam\Actions\IamAction\RecordType;

/**
 * @phpstan-import-type EndpointShape from \Telnyx\Iam\Actions\IamAction\Endpoint
 *
 * @phpstan-type IamActionShape = array{
 *   id: string,
 *   description: string,
 *   endpoints: list<Endpoint|EndpointShape>,
 *   productID: string|null,
 *   recordType: RecordType|value-of<RecordType>,
 * }
 */
final class IamAction implements BaseModel
{
    /** @use SdkModel<IamActionShape> */
    use SdkModel;

    /**
     * The action ID, `<resource>.<verb>`.
     */
    #[Required]
    public string $id;

    /**
     * What the action allows.
     */
    #[Required]
    public string $description;

    /**
     * The operations that declare this action.
     *
     * @var list<Endpoint> $endpoints
     */
    #[Required(list: Endpoint::class)]
    public array $endpoints;

    /**
     * The product the action belongs to.
     */
    #[Required('product_id')]
    public ?string $productID;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * `new IamAction()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamAction::with(
     *   id: ..., description: ..., endpoints: ..., productID: ..., recordType: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamAction)
     *   ->withID(...)
     *   ->withDescription(...)
     *   ->withEndpoints(...)
     *   ->withProductID(...)
     *   ->withRecordType(...)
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
     * @param list<Endpoint|EndpointShape> $endpoints
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        string $description,
        array $endpoints,
        ?string $productID,
        RecordType|string $recordType,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['description'] = $description;
        $self['endpoints'] = $endpoints;
        $self['productID'] = $productID;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * The action ID, `<resource>.<verb>`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * What the action allows.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The operations that declare this action.
     *
     * @param list<Endpoint|EndpointShape> $endpoints
     */
    public function withEndpoints(array $endpoints): self
    {
        $self = clone $this;
        $self['endpoints'] = $endpoints;

        return $self;
    }

    /**
     * The product the action belongs to.
     */
    public function withProductID(?string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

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
}
