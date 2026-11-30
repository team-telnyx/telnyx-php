<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\RecordingDeletedWebhookEvent;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   deleteAfter: \DateTimeInterface,
 *   deletedAt: \DateTimeInterface,
 *   reason: 'retention',
 *   sessionID: string,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /** @var 'retention' $reason */
    #[Required]
    public string $reason = 'retention';

    /**
     * When the recording became due for deletion.
     */
    #[Required('delete_after')]
    public \DateTimeInterface $deleteAfter;

    /**
     * When the deletion completed.
     */
    #[Required('deleted_at')]
    public \DateTimeInterface $deletedAt;

    #[Required('session_id')]
    public string $sessionID;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(deleteAfter: ..., deletedAt: ..., sessionID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withDeleteAfter(...)->withDeletedAt(...)->withSessionID(...)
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
        \DateTimeInterface $deleteAfter,
        \DateTimeInterface $deletedAt,
        string $sessionID,
    ): self {
        $self = new self;

        $self['deleteAfter'] = $deleteAfter;
        $self['deletedAt'] = $deletedAt;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * When the recording became due for deletion.
     */
    public function withDeleteAfter(\DateTimeInterface $deleteAfter): self
    {
        $self = clone $this;
        $self['deleteAfter'] = $deleteAfter;

        return $self;
    }

    /**
     * When the deletion completed.
     */
    public function withDeletedAt(\DateTimeInterface $deletedAt): self
    {
        $self = clone $this;
        $self['deletedAt'] = $deletedAt;

        return $self;
    }

    /**
     * @param 'retention' $reason
     */
    public function withReason(string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }
}
