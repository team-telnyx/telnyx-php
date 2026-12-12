<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams\FilterStatus;

/**
 * Lists the organization's service accounts, newest first. Deleted service accounts are not listed.
 *
 * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccountsService::list()
 *
 * @phpstan-type ServiceAccountListParamsShape = array{
 *   filterNameContains?: string|null,
 *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class ServiceAccountListParams implements BaseModel
{
    /** @use SdkModel<ServiceAccountListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Keeps the service accounts whose name contains this text, without regard to case.
     */
    #[Optional]
    public ?string $filterNameContains;

    /**
     * Keeps the service accounts with these statuses. One value, or several separated by commas.
     *
     * @var list<value-of<FilterStatus>>|null $filterStatus
     */
    #[Optional(list: FilterStatus::class)]
    public ?array $filterStatus;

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
     * @param list<FilterStatus|value-of<FilterStatus>>|null $filterStatus
     */
    public static function with(
        ?string $filterNameContains = null,
        ?array $filterStatus = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $filterNameContains && $self['filterNameContains'] = $filterNameContains;
        null !== $filterStatus && $self['filterStatus'] = $filterStatus;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Keeps the service accounts whose name contains this text, without regard to case.
     */
    public function withFilterNameContains(string $filterNameContains): self
    {
        $self = clone $this;
        $self['filterNameContains'] = $filterNameContains;

        return $self;
    }

    /**
     * Keeps the service accounts with these statuses. One value, or several separated by commas.
     *
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus
     */
    public function withFilterStatus(array $filterStatus): self
    {
        $self = clone $this;
        $self['filterStatus'] = $filterStatus;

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
