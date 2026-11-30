<?php

declare(strict_types=1);

namespace Telnyx\Messaging10dlc\Brand\ExternalVetting;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams\VettingStatus;

/**
 * Get list of external vetting records for a given brand. Only ACTIVE records are returned unless `vettingStatus` is set.
 *
 * @see Telnyx\Services\Messaging10dlc\Brand\ExternalVettingService::list()
 *
 * @phpstan-type ExternalVettingListParamsShape = array{
 *   vettingStatus?: list<VettingStatus|value-of<VettingStatus>>|null
 * }
 */
final class ExternalVettingListParams implements BaseModel
{
    /** @use SdkModel<ExternalVettingListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter vetting records by status. Repeat the parameter to include multiple statuses, for example `?vettingStatus=ACTIVE&vettingStatus=EXPIRED`.
     *
     * @var list<value-of<VettingStatus>>|null $vettingStatus
     */
    #[Optional(list: VettingStatus::class)]
    public ?array $vettingStatus;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<VettingStatus|value-of<VettingStatus>>|null $vettingStatus
     */
    public static function with(?array $vettingStatus = null): self
    {
        $self = new self;

        null !== $vettingStatus && $self['vettingStatus'] = $vettingStatus;

        return $self;
    }

    /**
     * Filter vetting records by status. Repeat the parameter to include multiple statuses, for example `?vettingStatus=ACTIVE&vettingStatus=EXPIRED`.
     *
     * @param list<VettingStatus|value-of<VettingStatus>> $vettingStatus
     */
    public function withVettingStatus(array $vettingStatus): self
    {
        $self = clone $this;
        $self['vettingStatus'] = $vettingStatus;

        return $self;
    }
}
