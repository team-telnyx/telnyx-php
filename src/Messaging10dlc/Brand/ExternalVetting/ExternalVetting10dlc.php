<?php

declare(strict_types=1);

namespace Telnyx\Messaging10dlc\Brand\ExternalVetting;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc\VettingStatus;

/**
 * @phpstan-type ExternalVetting10dlcShape = array{
 *   createDate?: string|null,
 *   evpID?: string|null,
 *   expirationDate?: \DateTimeInterface|null,
 *   validUntil?: \DateTimeInterface|null,
 *   vettedDate?: string|null,
 *   vettingClass?: string|null,
 *   vettingID?: string|null,
 *   vettingScore?: int|null,
 *   vettingStatus?: null|VettingStatus|value-of<VettingStatus>,
 *   vettingToken?: string|null,
 * }
 */
final class ExternalVetting10dlc implements BaseModel
{
    /** @use SdkModel<ExternalVetting10dlcShape> */
    use SdkModel;

    /**
     * Vetting submission date. This is the date when the vetting request is generated in ISO 8601 format.
     */
    #[Optional]
    public ?string $createDate;

    /**
     * External vetting provider ID for the brand.
     */
    #[Optional('evpId')]
    public ?string $evpID;

    /**
     * Date the vet actually expired, in ISO 8601 format. Null while the record is active, and can also be null on some expired records.
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $expirationDate;

    /**
     * Expiry date assigned to the vet by the vetting provider, in ISO 8601 format. This may differ from the date the vet actually expired (see expirationDate).
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $validUntil;

    /**
     * Vetting effective date. This is the date when vetting was completed, or the starting effective date in ISO 8601 format. If this date is missing, then the vetting was not complete or not valid.
     */
    #[Optional]
    public ?string $vettedDate;

    /**
     * Identifies the vetting classification.
     */
    #[Optional]
    public ?string $vettingClass;

    /**
     * Unique ID that identifies a vetting transaction performed by a vetting provider. This ID is provided by the vetting provider at time of vetting.
     */
    #[Optional('vettingId')]
    public ?string $vettingID;

    /**
     * Vetting score ranging from 0-100.
     */
    #[Optional]
    public ?int $vettingScore;

    /**
     * Status of the vetting record.
     *
     * @var value-of<VettingStatus>|null $vettingStatus
     */
    #[Optional(enum: VettingStatus::class)]
    public ?string $vettingStatus;

    /**
     * Required by some providers for vetting record confirmation.
     */
    #[Optional]
    public ?string $vettingToken;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param VettingStatus|value-of<VettingStatus>|null $vettingStatus
     */
    public static function with(
        \DateTimeInterface|Omitted|null $expirationDate = Omitted::VALUE,
        \DateTimeInterface|Omitted|null $validUntil = Omitted::VALUE,
        ?string $createDate = null,
        ?string $evpID = null,
        ?string $vettedDate = null,
        ?string $vettingClass = null,
        ?string $vettingID = null,
        ?int $vettingScore = null,
        VettingStatus|string|null $vettingStatus = null,
        ?string $vettingToken = null,
    ): self {
        $self = new self;

        null !== $createDate && $self['createDate'] = $createDate;
        null !== $evpID && $self['evpID'] = $evpID;
        Omitted::VALUE !== $expirationDate && $self['expirationDate'] = $expirationDate;
        Omitted::VALUE !== $validUntil && $self['validUntil'] = $validUntil;
        null !== $vettedDate && $self['vettedDate'] = $vettedDate;
        null !== $vettingClass && $self['vettingClass'] = $vettingClass;
        null !== $vettingID && $self['vettingID'] = $vettingID;
        null !== $vettingScore && $self['vettingScore'] = $vettingScore;
        null !== $vettingStatus && $self['vettingStatus'] = $vettingStatus;
        null !== $vettingToken && $self['vettingToken'] = $vettingToken;

        return $self;
    }

    /**
     * Vetting submission date. This is the date when the vetting request is generated in ISO 8601 format.
     */
    public function withCreateDate(string $createDate): self
    {
        $self = clone $this;
        $self['createDate'] = $createDate;

        return $self;
    }

    /**
     * External vetting provider ID for the brand.
     */
    public function withEvpID(string $evpID): self
    {
        $self = clone $this;
        $self['evpID'] = $evpID;

        return $self;
    }

    /**
     * Date the vet actually expired, in ISO 8601 format. Null while the record is active, and can also be null on some expired records.
     */
    public function withExpirationDate(
        ?\DateTimeInterface $expirationDate
    ): self {
        $self = clone $this;
        $self['expirationDate'] = $expirationDate;

        return $self;
    }

    /**
     * Expiry date assigned to the vet by the vetting provider, in ISO 8601 format. This may differ from the date the vet actually expired (see expirationDate).
     */
    public function withValidUntil(?\DateTimeInterface $validUntil): self
    {
        $self = clone $this;
        $self['validUntil'] = $validUntil;

        return $self;
    }

    /**
     * Vetting effective date. This is the date when vetting was completed, or the starting effective date in ISO 8601 format. If this date is missing, then the vetting was not complete or not valid.
     */
    public function withVettedDate(string $vettedDate): self
    {
        $self = clone $this;
        $self['vettedDate'] = $vettedDate;

        return $self;
    }

    /**
     * Identifies the vetting classification.
     */
    public function withVettingClass(string $vettingClass): self
    {
        $self = clone $this;
        $self['vettingClass'] = $vettingClass;

        return $self;
    }

    /**
     * Unique ID that identifies a vetting transaction performed by a vetting provider. This ID is provided by the vetting provider at time of vetting.
     */
    public function withVettingID(string $vettingID): self
    {
        $self = clone $this;
        $self['vettingID'] = $vettingID;

        return $self;
    }

    /**
     * Vetting score ranging from 0-100.
     */
    public function withVettingScore(int $vettingScore): self
    {
        $self = clone $this;
        $self['vettingScore'] = $vettingScore;

        return $self;
    }

    /**
     * Status of the vetting record.
     *
     * @param VettingStatus|value-of<VettingStatus> $vettingStatus
     */
    public function withVettingStatus(VettingStatus|string $vettingStatus): self
    {
        $self = clone $this;
        $self['vettingStatus'] = $vettingStatus;

        return $self;
    }

    /**
     * Required by some providers for vetting record confirmation.
     */
    public function withVettingToken(string $vettingToken): self
    {
        $self = clone $this;
        $self['vettingToken'] = $vettingToken;

        return $self;
    }
}
