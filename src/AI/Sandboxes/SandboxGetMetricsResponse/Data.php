<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetMetricsResponse;

use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Latest;
use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Series;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Latest values plus the per-minute series for the requested range.
 *
 * @phpstan-import-type LatestShape from \Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Latest
 * @phpstan-import-type SeriesShape from \Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Series
 *
 * @phpstan-type DataShape = array{
 *   from: \DateTimeInterface,
 *   latest: null|Latest|LatestShape,
 *   sandboxID: string,
 *   series: list<Series|SeriesShape>,
 *   stepSeconds: int,
 *   to: \DateTimeInterface,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Start of the range.
     */
    #[Required]
    public \DateTimeInterface $from;

    /**
     * The most recent sample (taken every 15 s).
     */
    #[Required]
    public ?Latest $latest;

    /**
     * The sandbox.
     */
    #[Required('sandbox_id')]
    public string $sandboxID;

    /**
     * Per-minute samples in the range; empty when none are stored.
     *
     * @var list<Series> $series
     */
    #[Required(list: Series::class)]
    public array $series;

    /**
     * Series resolution in seconds (always 60).
     */
    #[Required('step_seconds')]
    public int $stepSeconds;

    /**
     * End of the range.
     */
    #[Required]
    public \DateTimeInterface $to;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   from: ..., latest: ..., sandboxID: ..., series: ..., stepSeconds: ..., to: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withFrom(...)
     *   ->withLatest(...)
     *   ->withSandboxID(...)
     *   ->withSeries(...)
     *   ->withStepSeconds(...)
     *   ->withTo(...)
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
     * @param Latest|LatestShape|null $latest
     * @param list<Series|SeriesShape> $series
     */
    public static function with(
        \DateTimeInterface $from,
        Latest|array|null $latest,
        string $sandboxID,
        array $series,
        int $stepSeconds,
        \DateTimeInterface $to,
    ): self {
        $self = new self;

        $self['from'] = $from;
        $self['latest'] = $latest;
        $self['sandboxID'] = $sandboxID;
        $self['series'] = $series;
        $self['stepSeconds'] = $stepSeconds;
        $self['to'] = $to;

        return $self;
    }

    /**
     * Start of the range.
     */
    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The most recent sample (taken every 15 s).
     *
     * @param Latest|LatestShape|null $latest
     */
    public function withLatest(Latest|array|null $latest): self
    {
        $self = clone $this;
        $self['latest'] = $latest;

        return $self;
    }

    /**
     * The sandbox.
     */
    public function withSandboxID(string $sandboxID): self
    {
        $self = clone $this;
        $self['sandboxID'] = $sandboxID;

        return $self;
    }

    /**
     * Per-minute samples in the range; empty when none are stored.
     *
     * @param list<Series|SeriesShape> $series
     */
    public function withSeries(array $series): self
    {
        $self = clone $this;
        $self['series'] = $series;

        return $self;
    }

    /**
     * Series resolution in seconds (always 60).
     */
    public function withStepSeconds(int $stepSeconds): self
    {
        $self = clone $this;
        $self['stepSeconds'] = $stepSeconds;

        return $self;
    }

    /**
     * End of the range.
     */
    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
