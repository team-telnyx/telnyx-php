<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data;

use Telnyx\AI\Sandboxes\LogStream;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogGap\Reason;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Output that isn't available, reported in place instead of being skipped.
 *
 * @phpstan-type LogGapShape = array{
 *   fromTs: \DateTimeInterface|null,
 *   position: string,
 *   reason: Reason|value-of<Reason>,
 *   records: int|null,
 *   stream: null|LogStream|value-of<LogStream>,
 *   toTs: \DateTimeInterface|null,
 *   type: 'gap',
 * }
 */
final class LogGap implements BaseModel
{
    /** @use SdkModel<LogGapShape> */
    use SdkModel;

    /** @var 'gap' $type */
    #[Required]
    public string $type = 'gap';

    /**
     * Start of the missing range; `null` when unknown.
     */
    #[Required('from_ts')]
    public ?\DateTimeInterface $fromTs;

    /**
     * Opaque position of the gap; pass it as `page[after]` (or `Last-Event-ID`) to continue right after it.
     */
    #[Required]
    public string $position;

    /**
     * Why the output isn't there: `expired` (past its retention, removed from your bucket, or changed there), `log_bucket_unavailable` (your log bucket couldn't be written, so the output wasn't stored), or `size_cap_reached` (the sandbox's output passed the size cap).
     *
     * @var value-of<Reason> $reason
     */
    #[Required(enum: Reason::class)]
    public string $reason;

    /**
     * How many lines are missing; `null` when unknown.
     */
    #[Required]
    public ?int $records;

    /**
     * Which output stream a line came from.
     *
     * @var value-of<LogStream>|null $stream
     */
    #[Required(enum: LogStream::class)]
    public ?string $stream;

    /**
     * End of the missing range; `null` when unknown.
     */
    #[Required('to_ts')]
    public ?\DateTimeInterface $toTs;

    /**
     * `new LogGap()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LogGap::with(
     *   fromTs: ..., position: ..., reason: ..., records: ..., stream: ..., toTs: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LogGap)
     *   ->withFromTs(...)
     *   ->withPosition(...)
     *   ->withReason(...)
     *   ->withRecords(...)
     *   ->withStream(...)
     *   ->withToTs(...)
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
     * @param Reason|value-of<Reason> $reason
     * @param LogStream|value-of<LogStream>|null $stream
     */
    public static function with(
        ?\DateTimeInterface $fromTs,
        string $position,
        Reason|string $reason,
        ?int $records,
        LogStream|string|null $stream,
        ?\DateTimeInterface $toTs,
    ): self {
        $self = new self;

        $self['fromTs'] = $fromTs;
        $self['position'] = $position;
        $self['reason'] = $reason;
        $self['records'] = $records;
        $self['stream'] = $stream;
        $self['toTs'] = $toTs;

        return $self;
    }

    /**
     * Start of the missing range; `null` when unknown.
     */
    public function withFromTs(?\DateTimeInterface $fromTs): self
    {
        $self = clone $this;
        $self['fromTs'] = $fromTs;

        return $self;
    }

    /**
     * Opaque position of the gap; pass it as `page[after]` (or `Last-Event-ID`) to continue right after it.
     */
    public function withPosition(string $position): self
    {
        $self = clone $this;
        $self['position'] = $position;

        return $self;
    }

    /**
     * Why the output isn't there: `expired` (past its retention, removed from your bucket, or changed there), `log_bucket_unavailable` (your log bucket couldn't be written, so the output wasn't stored), or `size_cap_reached` (the sandbox's output passed the size cap).
     *
     * @param Reason|value-of<Reason> $reason
     */
    public function withReason(Reason|string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * How many lines are missing; `null` when unknown.
     */
    public function withRecords(?int $records): self
    {
        $self = clone $this;
        $self['records'] = $records;

        return $self;
    }

    /**
     * Which output stream a line came from.
     *
     * @param LogStream|value-of<LogStream>|null $stream
     */
    public function withStream(LogStream|string|null $stream): self
    {
        $self = clone $this;
        $self['stream'] = $stream;

        return $self;
    }

    /**
     * End of the missing range; `null` when unknown.
     */
    public function withToTs(?\DateTimeInterface $toTs): self
    {
        $self = clone $this;
        $self['toTs'] = $toTs;

        return $self;
    }

    /**
     * @param 'gap' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
