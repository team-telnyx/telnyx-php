<?php

declare(strict_types=1);

namespace Telnyx\AI;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists the GPU types you can rent: each with the GPU counts it can be rented with, the CPU, memory and disk a sandbox of that type gets per GPU, and your organization's current price for it (`prices`). Types are priced per GPU per minute and billed per second while a sandbox runs.
 *
 * A sandbox's `gpu.count` must be one of the type's `allowed_counts`. The largest is the number of GPUs on a node of the type, so it rents the whole node; a smaller count, such as `1`, rents that many of the node's GPUs. Read the count from this list rather than hard-coding it. A sandbox's CPU, memory and disk are the type's per-GPU defaults × its GPU count. Requesting a type or count that isn't listed fails with `resources_not_allowed`.
 *
 * @see Telnyx\Services\AIService::retrieveSandboxGPUTypes()
 *
 * @phpstan-type AIRetrieveSandboxGPUTypesParamsShape = array{
 *   pageNumber?: int|null, pageSize?: int|null
 * }
 */
final class AIRetrieveSandboxGPUTypesParams implements BaseModel
{
    /** @use SdkModel<AIRetrieveSandboxGPUTypesParamsShape> */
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
        ?int $pageNumber = null,
        ?int $pageSize = null
    ): self {
        $self = new self;

        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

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
}
