<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatus;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatusNe;

/**
 * Lists the API keys of every user of the organization, the owner's included, newest first, with each key's user, status, and when it was last used. Deleted keys and the keys of blocked users are not listed. API keys are created in Mission Control Portal or at `POST /v2/api_keys`, and a key's value is never returned here.
 *
 * Its action is `organization_api_keys.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\APIKeysService::list()
 *
 * @phpstan-type APIKeyListParamsShape = array{
 *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>|null,
 *   filterStatusNe?: null|FilterStatusNe|value-of<FilterStatusNe>,
 *   filterUserID?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class APIKeyListParams implements BaseModel
{
    /** @use SdkModel<APIKeyListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Keeps the keys with these statuses. One value, or several separated by commas.
     *
     * @var list<value-of<FilterStatus>>|null $filterStatus
     */
    #[Optional(list: FilterStatus::class)]
    public ?array $filterStatus;

    /**
     * Leaves out the keys with this status.
     *
     * @var value-of<FilterStatusNe>|null $filterStatusNe
     */
    #[Optional(enum: FilterStatusNe::class)]
    public ?string $filterStatusNe;

    /**
     * Keeps the keys of this user.
     */
    #[Optional]
    public ?string $filterUserID;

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
     * @param FilterStatusNe|value-of<FilterStatusNe>|null $filterStatusNe
     */
    public static function with(
        ?array $filterStatus = null,
        FilterStatusNe|string|null $filterStatusNe = null,
        ?string $filterUserID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $filterStatus && $self['filterStatus'] = $filterStatus;
        null !== $filterStatusNe && $self['filterStatusNe'] = $filterStatusNe;
        null !== $filterUserID && $self['filterUserID'] = $filterUserID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Keeps the keys with these statuses. One value, or several separated by commas.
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
     * Leaves out the keys with this status.
     *
     * @param FilterStatusNe|value-of<FilterStatusNe> $filterStatusNe
     */
    public function withFilterStatusNe(
        FilterStatusNe|string $filterStatusNe
    ): self {
        $self = clone $this;
        $self['filterStatusNe'] = $filterStatusNe;

        return $self;
    }

    /**
     * Keeps the keys of this user.
     */
    public function withFilterUserID(string $filterUserID): self
    {
        $self = clone $this;
        $self['filterUserID'] = $filterUserID;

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
