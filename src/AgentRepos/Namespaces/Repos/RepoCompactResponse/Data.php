<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoCompactResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   bytesAfter: int, bytesBefore: int, packsAfter: int, packsBefore: int
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * sum of the pack file sizes after the compaction, in bytes.
     */
    #[Required('bytes_after')]
    public int $bytesAfter;

    /**
     * sum of the pack file sizes before the compaction, in bytes.
     */
    #[Required('bytes_before')]
    public int $bytesBefore;

    /**
     * number of pack files after the compaction.
     */
    #[Required('packs_after')]
    public int $packsAfter;

    /**
     * number of pack files before the compaction.
     */
    #[Required('packs_before')]
    public int $packsBefore;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(bytesAfter: ..., bytesBefore: ..., packsAfter: ..., packsBefore: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withBytesAfter(...)
     *   ->withBytesBefore(...)
     *   ->withPacksAfter(...)
     *   ->withPacksBefore(...)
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
     */
    public static function with(
        int $bytesAfter,
        int $bytesBefore,
        int $packsAfter,
        int $packsBefore
    ): self {
        $self = new self;

        $self['bytesAfter'] = $bytesAfter;
        $self['bytesBefore'] = $bytesBefore;
        $self['packsAfter'] = $packsAfter;
        $self['packsBefore'] = $packsBefore;

        return $self;
    }

    /**
     * sum of the pack file sizes after the compaction, in bytes.
     */
    public function withBytesAfter(int $bytesAfter): self
    {
        $self = clone $this;
        $self['bytesAfter'] = $bytesAfter;

        return $self;
    }

    /**
     * sum of the pack file sizes before the compaction, in bytes.
     */
    public function withBytesBefore(int $bytesBefore): self
    {
        $self = clone $this;
        $self['bytesBefore'] = $bytesBefore;

        return $self;
    }

    /**
     * number of pack files after the compaction.
     */
    public function withPacksAfter(int $packsAfter): self
    {
        $self = clone $this;
        $self['packsAfter'] = $packsAfter;

        return $self;
    }

    /**
     * number of pack files before the compaction.
     */
    public function withPacksBefore(int $packsBefore): self
    {
        $self = clone $this;
        $self['packsBefore'] = $packsBefore;

        return $self;
    }
}
