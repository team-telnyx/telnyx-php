<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent\Data\FailureReason;

/**
 * @phpstan-type DataShape = array{
 *   deleteAfter: \DateTimeInterface,
 *   failureReason: FailureReason|value-of<FailureReason>,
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

    /** @var value-of<FailureReason> $failureReason */
    #[Required('failure_reason', enum: FailureReason::class)]
    public string $failureReason;

    #[Required('session_id')]
    public string $sessionID;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(deleteAfter: ..., failureReason: ..., sessionID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withDeleteAfter(...)->withFailureReason(...)->withSessionID(...)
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
     * @param FailureReason|value-of<FailureReason> $failureReason
     */
    public static function with(
        \DateTimeInterface $deleteAfter,
        FailureReason|string $failureReason,
        string $sessionID,
    ): self {
        $self = new self;

        $self['deleteAfter'] = $deleteAfter;
        $self['failureReason'] = $failureReason;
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
     * @param FailureReason|value-of<FailureReason> $failureReason
     */
    public function withFailureReason(FailureReason|string $failureReason): self
    {
        $self = clone $this;
        $self['failureReason'] = $failureReason;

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
