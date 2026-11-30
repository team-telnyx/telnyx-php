<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists the sandbox's execs, newest first, optionally filtered by `status`. Works on terminated sandboxes too, while they're readable. A status here may lag the process by up to about 15 s; `GET /ai/sandboxes/{sandbox_id}/execs/{exec_id}` asks the sandbox.
 *
 * @see Telnyx\Services\AI\Sandboxes\ExecsService::list()
 *
 * @phpstan-type ExecListParamsShape = array{
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   status?: list<ExecStatus|value-of<ExecStatus>>|null,
 * }
 */
final class ExecListParams implements BaseModel
{
    /** @use SdkModel<ExecListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Page number (1-based).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Number of items per page (max 100).
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * One or more statuses (repeat the parameter).
     *
     * @var list<value-of<ExecStatus>>|null $status
     */
    #[Optional(list: ExecStatus::class)]
    public ?array $status;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ExecStatus|value-of<ExecStatus>>|null $status
     */
    public static function with(
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $status = null
    ): self {
        $self = new self;

        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $status && $self['status'] = $status;

        return $self;
    }

    /**
     * Page number (1-based).
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Number of items per page (max 100).
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * One or more statuses (repeat the parameter).
     *
     * @param list<ExecStatus|value-of<ExecStatus>> $status
     */
    public function withStatus(array $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
