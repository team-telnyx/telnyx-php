<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data;

use Telnyx\AI\Sandboxes\LogStream;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One line of the sandbox's output.
 *
 * @phpstan-type LogLineShape = array{
 *   line: string,
 *   position: string,
 *   stream: LogStream|value-of<LogStream>,
 *   ts: \DateTimeInterface,
 *   type: 'line',
 * }
 */
final class LogLine implements BaseModel
{
    /** @use SdkModel<LogLineShape> */
    use SdkModel;

    /** @var 'line' $type */
    #[Required]
    public string $type = 'line';

    /**
     * The text, without its newline. Lines are cut at 256 KiB, and bytes that weren't valid UTF-8 appear as U+FFFD.
     */
    #[Required]
    public string $line;

    /**
     * Opaque position of this line; pass it as `page[after]` (or `Last-Event-ID`) to continue right after it.
     */
    #[Required]
    public string $position;

    /**
     * `stdout` or `stderr`.
     *
     * @var value-of<LogStream> $stream
     */
    #[Required(enum: LogStream::class)]
    public string $stream;

    /**
     * When the container runtime wrote the line.
     */
    #[Required]
    public \DateTimeInterface $ts;

    /**
     * `new LogLine()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LogLine::with(line: ..., position: ..., stream: ..., ts: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LogLine)->withLine(...)->withPosition(...)->withStream(...)->withTs(...)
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
     * @param LogStream|value-of<LogStream> $stream
     */
    public static function with(
        string $line,
        string $position,
        LogStream|string $stream,
        \DateTimeInterface $ts,
    ): self {
        $self = new self;

        $self['line'] = $line;
        $self['position'] = $position;
        $self['stream'] = $stream;
        $self['ts'] = $ts;

        return $self;
    }

    /**
     * The text, without its newline. Lines are cut at 256 KiB, and bytes that weren't valid UTF-8 appear as U+FFFD.
     */
    public function withLine(string $line): self
    {
        $self = clone $this;
        $self['line'] = $line;

        return $self;
    }

    /**
     * Opaque position of this line; pass it as `page[after]` (or `Last-Event-ID`) to continue right after it.
     */
    public function withPosition(string $position): self
    {
        $self = clone $this;
        $self['position'] = $position;

        return $self;
    }

    /**
     * `stdout` or `stderr`.
     *
     * @param LogStream|value-of<LogStream> $stream
     */
    public function withStream(LogStream|string $stream): self
    {
        $self = clone $this;
        $self['stream'] = $stream;

        return $self;
    }

    /**
     * When the container runtime wrote the line.
     */
    public function withTs(\DateTimeInterface $ts): self
    {
        $self = clone $this;
        $self['ts'] = $ts;

        return $self;
    }

    /**
     * @param 'line' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
