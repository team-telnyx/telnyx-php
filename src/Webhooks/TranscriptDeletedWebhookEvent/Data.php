<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\TranscriptDeletedWebhookEvent;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   deletedAt: \DateTimeInterface, segmentCount: int, sessionID: string
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * When the transcript was deleted.
     */
    #[Required('deleted_at')]
    public \DateTimeInterface $deletedAt;

    /**
     * Transcript segments removed.
     */
    #[Required('segment_count')]
    public int $segmentCount;

    #[Required('session_id')]
    public string $sessionID;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(deletedAt: ..., segmentCount: ..., sessionID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withDeletedAt(...)->withSegmentCount(...)->withSessionID(...)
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
        \DateTimeInterface $deletedAt,
        int $segmentCount,
        string $sessionID
    ): self {
        $self = new self;

        $self['deletedAt'] = $deletedAt;
        $self['segmentCount'] = $segmentCount;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * When the transcript was deleted.
     */
    public function withDeletedAt(\DateTimeInterface $deletedAt): self
    {
        $self = clone $this;
        $self['deletedAt'] = $deletedAt;

        return $self;
    }

    /**
     * Transcript segments removed.
     */
    public function withSegmentCount(int $segmentCount): self
    {
        $self = clone $this;
        $self['segmentCount'] = $segmentCount;

        return $self;
    }

    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }
}
