<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Grants\GrantListParams\FilterPrincipalType;

/**
 * Lists the organization's grants, newest first. Filter by role to see who holds it, or by principal to see the roles a user or a service account holds.
 *
 * Its action is `iam_grants.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\GrantsService::list()
 *
 * @phpstan-type GrantListParamsShape = array{
 *   filterPrincipalID?: string|null,
 *   filterPrincipalType?: null|FilterPrincipalType|value-of<FilterPrincipalType>,
 *   filterRoleID?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class GrantListParams implements BaseModel
{
    /** @use SdkModel<GrantListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Keeps the grants to this user or service account.
     */
    #[Optional]
    public ?string $filterPrincipalID;

    /**
     * Keep grants for this principal type: `user`, `service_account`, or `group`.
     *
     * @var value-of<FilterPrincipalType>|null $filterPrincipalType
     */
    #[Optional(enum: FilterPrincipalType::class)]
    public ?string $filterPrincipalType;

    /**
     * Keeps the grants of this role.
     */
    #[Optional]
    public ?string $filterRoleID;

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
     *
     * @param FilterPrincipalType|value-of<FilterPrincipalType>|null $filterPrincipalType
     */
    public static function with(
        ?string $filterPrincipalID = null,
        FilterPrincipalType|string|null $filterPrincipalType = null,
        ?string $filterRoleID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $filterPrincipalID && $self['filterPrincipalID'] = $filterPrincipalID;
        null !== $filterPrincipalType && $self['filterPrincipalType'] = $filterPrincipalType;
        null !== $filterRoleID && $self['filterRoleID'] = $filterRoleID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Keeps the grants to this user or service account.
     */
    public function withFilterPrincipalID(string $filterPrincipalID): self
    {
        $self = clone $this;
        $self['filterPrincipalID'] = $filterPrincipalID;

        return $self;
    }

    /**
     * Keep grants for this principal type: `user`, `service_account`, or `group`.
     *
     * @param FilterPrincipalType|value-of<FilterPrincipalType> $filterPrincipalType
     */
    public function withFilterPrincipalType(
        FilterPrincipalType|string $filterPrincipalType
    ): self {
        $self = clone $this;
        $self['filterPrincipalType'] = $filterPrincipalType;

        return $self;
    }

    /**
     * Keeps the grants of this role.
     */
    public function withFilterRoleID(string $filterRoleID): self
    {
        $self = clone $this;
        $self['filterRoleID'] = $filterRoleID;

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
