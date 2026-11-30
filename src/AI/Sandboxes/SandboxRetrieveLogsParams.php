<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The output (stdout and stderr) of the sandbox's main process. Exec output isn't included; read it through the exec attach WebSocket.
 *
 * - **`follow=false` (default):** one page of stored output as JSON, in order. Paging uses a cursor, not page numbers, because the log keeps growing: pass `meta.next_page_after` as `page[after]` for the next page. `meta.next_page_after` is `null` once you've reached the end of what's stored so far; keep your last position to poll a running sandbox.
 * - **`follow=true`:** a Server-Sent Events stream (`text/event-stream`): the output stored so far, then new output a few seconds after the sandbox prints it. Every `log` and `gap` event's `id` is a position: after a cut connection (e.g. the edge proxy's ~600 s connection limit), reconnect with `Last-Event-ID` (or `page[after]`) to continue without gaps or duplicates. A heartbeat comment arrives every 30 s. Once the sandbox has ended and every stored line was sent, an `end` event says how its log ended: `complete`, `incomplete` (with `reason`), or `settling` (a later read may return more); then the stream closes. A sandbox that hasn't ended, queued ones included, never gets `end`.
 *
 * Every line names its stream, and `stream=stdout|stderr` keeps only that stream's lines (and the gaps that touch it), with either value of `follow`. Lines are in the order they were stored, which closely follows the order the sandbox printed them (lines a few seconds apart can interleave); each carries the time it was written, to the nanosecond. Lines are cut at 256 KiB, and bytes that weren't valid UTF-8 appear as U+FFFD.
 *
 * Output that isn't available is shown in place as a `gap` entry, never skipped, with its reason: `expired` (past its retention, or removed or changed in your bucket), `log_bucket_unavailable` (your bucket couldn't be written) or `size_cap_reached`. A position that isn't one this API returned is a `422`.
 *
 * The logs are stored in your own Cloud Storage bucket (the sandbox's `log_bucket`), where you can also read them with any S3 tool: under `sandboxes/{sandbox_id}/`, zstd-compressed NDJSON objects, one record per line, `{"ts": …, "stream": "stdout"|"stderr", "line": …}`: chunk objects (`chunks/<sha256>.ndjson.zst`) while the sandbox runs, then the whole log as `logs-<id>-<nnnn>.ndjson.zst`.
 *
 * @see Telnyx\Services\AI\SandboxesService::retrieveLogs()
 *
 * @phpstan-type SandboxRetrieveLogsParamsShape = array{
 *   follow?: bool|null,
 *   pageAfter?: string|null,
 *   pageSize?: int|null,
 *   stream?: null|LogStream|value-of<LogStream>,
 *   lastEventID?: string|null,
 * }
 */
final class SandboxRetrieveLogsParams implements BaseModel
{
    /** @use SdkModel<SandboxRetrieveLogsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * `false`: one page of stored output as JSON. `true`: a Server-Sent Events stream of the stored output, then new output as it's stored, until the sandbox ends.
     */
    #[Optional]
    public ?bool $follow;

    /**
     * Continue after this position (`meta.next_page_after`, or an event `id`). Omit it to start at the beginning of the retained log.
     */
    #[Optional]
    public ?string $pageAfter;

    /**
     * Entries per page (max 100); `follow=false` only.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * Only `stdout` or only `stderr` (and the gaps that touch it), with either value of `follow`.
     *
     * @var value-of<LogStream>|null $stream
     */
    #[Optional(enum: LogStream::class)]
    public ?string $stream;

    #[Optional]
    public ?string $lastEventID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param LogStream|value-of<LogStream>|null $stream
     */
    public static function with(
        ?bool $follow = null,
        ?string $pageAfter = null,
        ?int $pageSize = null,
        LogStream|string|null $stream = null,
        ?string $lastEventID = null,
    ): self {
        $self = new self;

        null !== $follow && $self['follow'] = $follow;
        null !== $pageAfter && $self['pageAfter'] = $pageAfter;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $stream && $self['stream'] = $stream;
        null !== $lastEventID && $self['lastEventID'] = $lastEventID;

        return $self;
    }

    /**
     * `false`: one page of stored output as JSON. `true`: a Server-Sent Events stream of the stored output, then new output as it's stored, until the sandbox ends.
     */
    public function withFollow(bool $follow): self
    {
        $self = clone $this;
        $self['follow'] = $follow;

        return $self;
    }

    /**
     * Continue after this position (`meta.next_page_after`, or an event `id`). Omit it to start at the beginning of the retained log.
     */
    public function withPageAfter(string $pageAfter): self
    {
        $self = clone $this;
        $self['pageAfter'] = $pageAfter;

        return $self;
    }

    /**
     * Entries per page (max 100); `follow=false` only.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Only `stdout` or only `stderr` (and the gaps that touch it), with either value of `follow`.
     *
     * @param LogStream|value-of<LogStream> $stream
     */
    public function withStream(LogStream|string $stream): self
    {
        $self = clone $this;
        $self['stream'] = $stream;

        return $self;
    }

    public function withLastEventID(string $lastEventID): self
    {
        $self = clone $this;
        $self['lastEventID'] = $lastEventID;

        return $self;
    }
}
