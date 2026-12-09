<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations\Quality;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * List per-call quality records of AI Assistant voice calls, newest call first, filtered by assistant, assistant version and the time the call ended. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
 *
 * @see Telnyx\Services\AI\Conversations\QualityService::list()
 *
 * @phpstan-type QualityListParamsShape = array{
 *   assistantID?: string|null,
 *   assistantVersionID?: string|null,
 *   endedAtGte?: \DateTimeInterface|null,
 *   endedAtLte?: \DateTimeInterface|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class QualityListParams implements BaseModel
{
    /** @use SdkModel<QualityListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Only calls handled by this assistant.
     */
    #[Optional]
    public ?string $assistantID;

    /**
     * Only calls that ran this assistant version.
     */
    #[Optional]
    public ?string $assistantVersionID;

    /**
     * Only calls that ended at or after this time (ISO 8601).
     */
    #[Optional]
    public ?\DateTimeInterface $endedAtGte;

    /**
     * Only calls that ended at or before this time (ISO 8601).
     */
    #[Optional]
    public ?\DateTimeInterface $endedAtLte;

    /**
     * Page number (1-based).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Records per page.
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
        ?string $assistantID = null,
        ?string $assistantVersionID = null,
        ?\DateTimeInterface $endedAtGte = null,
        ?\DateTimeInterface $endedAtLte = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $assistantID && $self['assistantID'] = $assistantID;
        null !== $assistantVersionID && $self['assistantVersionID'] = $assistantVersionID;
        null !== $endedAtGte && $self['endedAtGte'] = $endedAtGte;
        null !== $endedAtLte && $self['endedAtLte'] = $endedAtLte;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Only calls handled by this assistant.
     */
    public function withAssistantID(string $assistantID): self
    {
        $self = clone $this;
        $self['assistantID'] = $assistantID;

        return $self;
    }

    /**
     * Only calls that ran this assistant version.
     */
    public function withAssistantVersionID(string $assistantVersionID): self
    {
        $self = clone $this;
        $self['assistantVersionID'] = $assistantVersionID;

        return $self;
    }

    /**
     * Only calls that ended at or after this time (ISO 8601).
     */
    public function withEndedAtGte(\DateTimeInterface $endedAtGte): self
    {
        $self = clone $this;
        $self['endedAtGte'] = $endedAtGte;

        return $self;
    }

    /**
     * Only calls that ended at or before this time (ISO 8601).
     */
    public function withEndedAtLte(\DateTimeInterface $endedAtLte): self
    {
        $self = clone $this;
        $self['endedAtLte'] = $endedAtLte;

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
     * Records per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
