<?php

declare(strict_types=1);

namespace Telnyx\Iam\Actions;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists the actions that routes declare and statements allow or deny, with the operations each action covers. The catalog is the same for every organization. Search it by action ID, description, or path, or filter it by product or by the path of an operation.
 *
 * Its action is `actions.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ActionsService::list()
 *
 * @phpstan-type ActionListParamsShape = array{
 *   filterPath?: string|null,
 *   filterPathContains?: string|null,
 *   filterProductID?: string|null,
 *   filterSearch?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class ActionListParams implements BaseModel
{
    /** @use SdkModel<ActionListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Keeps the actions with an operation at exactly this path.
     */
    #[Optional]
    public ?string $filterPath;

    /**
     * Keeps the actions with an operation whose path contains this text.
     */
    #[Optional]
    public ?string $filterPathContains;

    /**
     * Keeps the actions of one product.
     */
    #[Optional]
    public ?string $filterProductID;

    /**
     * Matches the action ID, its description, or the path of an operation it covers.
     */
    #[Optional]
    public ?string $filterSearch;

    /**
     * The page to return, counting from 1.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * The number of results per page.
     */
    #[Optional]
    public ?int $pageSize;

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
        ?string $filterPath = null,
        ?string $filterPathContains = null,
        ?string $filterProductID = null,
        ?string $filterSearch = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $filterPath && $self['filterPath'] = $filterPath;
        null !== $filterPathContains && $self['filterPathContains'] = $filterPathContains;
        null !== $filterProductID && $self['filterProductID'] = $filterProductID;
        null !== $filterSearch && $self['filterSearch'] = $filterSearch;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Keeps the actions with an operation at exactly this path.
     */
    public function withFilterPath(string $filterPath): self
    {
        $self = clone $this;
        $self['filterPath'] = $filterPath;

        return $self;
    }

    /**
     * Keeps the actions with an operation whose path contains this text.
     */
    public function withFilterPathContains(string $filterPathContains): self
    {
        $self = clone $this;
        $self['filterPathContains'] = $filterPathContains;

        return $self;
    }

    /**
     * Keeps the actions of one product.
     */
    public function withFilterProductID(string $filterProductID): self
    {
        $self = clone $this;
        $self['filterProductID'] = $filterProductID;

        return $self;
    }

    /**
     * Matches the action ID, its description, or the path of an operation it covers.
     */
    public function withFilterSearch(string $filterSearch): self
    {
        $self = clone $this;
        $self['filterSearch'] = $filterSearch;

        return $self;
    }

    /**
     * The page to return, counting from 1.
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * The number of results per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
