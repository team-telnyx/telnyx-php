<?php

declare(strict_types=1);

namespace Telnyx\AI\AIGetSandboxGPUTypesResponse;

use Telnyx\AI\AIGetSandboxGPUTypesResponse\Data\CPU;
use Telnyx\AI\AIGetSandboxGPUTypesResponse\Data\Price;
use Telnyx\AI\IntRange;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A GPU type you can rent; only types you can rent now are listed.
 *
 * @phpstan-import-type CPUShape from \Telnyx\AI\AIGetSandboxGPUTypesResponse\Data\CPU
 * @phpstan-import-type IntRangeShape from \Telnyx\AI\IntRange
 * @phpstan-import-type PriceShape from \Telnyx\AI\AIGetSandboxGPUTypesResponse\Data\Price
 *
 * @phpstan-type DataShape = array{
 *   allowedCounts: list<int>,
 *   cpu: CPU|CPUShape,
 *   diskGib: IntRange|IntRangeShape,
 *   memoryMib: IntRange|IntRangeShape,
 *   prices: list<Price|PriceShape>|null,
 *   rootDiskGib: int,
 *   type: string,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The GPU counts that can be requested as `gpu.count`, in ascending order. The largest is the number of GPUs on a node of this type, so it rents the whole node. Read `gpu.count` from this list rather than hard-coding it.
     *
     * @var list<int> $allowedCounts
     */
    #[Required('allowed_counts', list: 'int')]
    public array $allowedCounts;

    /**
     * CPU cores per GPU: a sandbox of this type gets `default` × its GPU count.
     */
    #[Required]
    public CPU $cpu;

    /**
     * Size in GiB of `/data`, the sandbox's own disk, per GPU: a sandbox of this type gets `default` × its GPU count.
     */
    #[Required('disk_gib')]
    public IntRange $diskGib;

    /**
     * Memory in MiB per GPU: a sandbox of this type gets `default` × its GPU count.
     */
    #[Required('memory_mib')]
    public IntRange $memoryMib;

    /**
     * Your organization's current price for this type, billed per second while a sandbox runs. A sandbox costs `amount` × `gpu.count` per minute. Prices can change, and a change applies to running sandboxes too. `null` when the price isn't available right now; it doesn't mean the type is free.
     *
     * @var list<Price>|null $prices
     */
    #[Required(list: Price::class)]
    public ?array $prices;

    /**
     * Limit in GiB of the root filesystem: the image plus everything written outside `/data`. It's for the whole sandbox, whatever its GPU count. Going past it ends the sandbox with `disk_limit_exceeded`.
     */
    #[Required('root_disk_gib')]
    public int $rootDiskGib;

    /**
     * GPU type, e.g. `B300`. Pass it as `gpu.type`.
     */
    #[Required]
    public string $type;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   allowedCounts: ...,
     *   cpu: ...,
     *   diskGib: ...,
     *   memoryMib: ...,
     *   prices: ...,
     *   rootDiskGib: ...,
     *   type: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withAllowedCounts(...)
     *   ->withCPU(...)
     *   ->withDiskGib(...)
     *   ->withMemoryMib(...)
     *   ->withPrices(...)
     *   ->withRootDiskGib(...)
     *   ->withType(...)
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
     * @param list<int> $allowedCounts
     * @param CPU|CPUShape $cpu
     * @param IntRange|IntRangeShape $diskGib
     * @param IntRange|IntRangeShape $memoryMib
     * @param list<Price|PriceShape>|null $prices
     */
    public static function with(
        array $allowedCounts,
        CPU|array $cpu,
        IntRange|array $diskGib,
        IntRange|array $memoryMib,
        ?array $prices,
        int $rootDiskGib,
        string $type,
    ): self {
        $self = new self;

        $self['allowedCounts'] = $allowedCounts;
        $self['cpu'] = $cpu;
        $self['diskGib'] = $diskGib;
        $self['memoryMib'] = $memoryMib;
        $self['prices'] = $prices;
        $self['rootDiskGib'] = $rootDiskGib;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The GPU counts that can be requested as `gpu.count`, in ascending order. The largest is the number of GPUs on a node of this type, so it rents the whole node. Read `gpu.count` from this list rather than hard-coding it.
     *
     * @param list<int> $allowedCounts
     */
    public function withAllowedCounts(array $allowedCounts): self
    {
        $self = clone $this;
        $self['allowedCounts'] = $allowedCounts;

        return $self;
    }

    /**
     * CPU cores per GPU: a sandbox of this type gets `default` × its GPU count.
     *
     * @param CPU|CPUShape $cpu
     */
    public function withCPU(CPU|array $cpu): self
    {
        $self = clone $this;
        $self['cpu'] = $cpu;

        return $self;
    }

    /**
     * Size in GiB of `/data`, the sandbox's own disk, per GPU: a sandbox of this type gets `default` × its GPU count.
     *
     * @param IntRange|IntRangeShape $diskGib
     */
    public function withDiskGib(IntRange|array $diskGib): self
    {
        $self = clone $this;
        $self['diskGib'] = $diskGib;

        return $self;
    }

    /**
     * Memory in MiB per GPU: a sandbox of this type gets `default` × its GPU count.
     *
     * @param IntRange|IntRangeShape $memoryMib
     */
    public function withMemoryMib(IntRange|array $memoryMib): self
    {
        $self = clone $this;
        $self['memoryMib'] = $memoryMib;

        return $self;
    }

    /**
     * Your organization's current price for this type, billed per second while a sandbox runs. A sandbox costs `amount` × `gpu.count` per minute. Prices can change, and a change applies to running sandboxes too. `null` when the price isn't available right now; it doesn't mean the type is free.
     *
     * @param list<Price|PriceShape>|null $prices
     */
    public function withPrices(?array $prices): self
    {
        $self = clone $this;
        $self['prices'] = $prices;

        return $self;
    }

    /**
     * Limit in GiB of the root filesystem: the image plus everything written outside `/data`. It's for the whole sandbox, whatever its GPU count. Going past it ends the sandbox with `disk_limit_exceeded`.
     */
    public function withRootDiskGib(int $rootDiskGib): self
    {
        $self = clone $this;
        $self['rootDiskGib'] = $rootDiskGib;

        return $self;
    }

    /**
     * GPU type, e.g. `B300`. Pass it as `gpu.type`.
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
