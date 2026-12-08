<?php

declare(strict_types=1);

namespace Telnyx\Messaging10dlc\Brand;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Update a brand's attributes by `brandId`.
 *
 * @see Telnyx\Services\Messaging10dlc\BrandService::update()
 *
 * @phpstan-type BrandUpdateParamsShape = array{
 *   altBusinessID?: string|null,
 *   altBusinessIDType?: null|AltBusinessIDType|value-of<AltBusinessIDType>,
 *   businessContactEmail?: string|null,
 *   city?: string|null,
 *   companyName?: string|null,
 *   country?: string|null,
 *   displayName?: string|null,
 *   ein?: string|null,
 *   email?: string|null,
 *   entityType?: null|EntityType|value-of<EntityType>,
 *   firstName?: string|null,
 *   identityStatus?: null|BrandIdentityStatus|value-of<BrandIdentityStatus>,
 *   ipAddress?: string|null,
 *   isReseller?: bool|null,
 *   lastName?: string|null,
 *   phone?: string|null,
 *   postalCode?: string|null,
 *   state?: string|null,
 *   stockExchange?: null|StockExchange|value-of<StockExchange>,
 *   stockSymbol?: string|null,
 *   street?: string|null,
 *   vertical?: null|Vertical|value-of<Vertical>,
 *   webhookFailoverURL?: string|null,
 *   webhookURL?: string|null,
 *   website?: string|null,
 * }
 */
final class BrandUpdateParams implements BaseModel
{
    /** @use SdkModel<BrandUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Alternate business identifier such as DUNS, LEI, or GIIN.
     */
    #[Optional('altBusinessId')]
    public ?string $altBusinessID;

    /**
     * An enumeration.
     *
     * @var value-of<AltBusinessIDType>|null $altBusinessIDType
     */
    #[Optional('altBusinessIdType', enum: AltBusinessIDType::class)]
    public ?string $altBusinessIDType;

    /**
     * Business contact email.
     *
     * Required if `entityType` will be changed to `PUBLIC_PROFIT`. Otherwise, it is recommended to either omit this field or set it to `null`.
     */
    #[Optional]
    public ?string $businessContactEmail;

    /**
     * City name.
     */
    #[Optional]
    public ?string $city;

    /**
     * (Required for Non-profit/private/public) Legal company name.
     */
    #[Optional]
    public ?string $companyName;

    /**
     * ISO2 2 characters country code. Example: US - United States.
     */
    #[Optional]
    public ?string $country;

    /**
     * Display or marketing name of the brand.
     */
    #[Optional]
    public ?string $displayName;

    /**
     * (Required for Non-profit) Government assigned corporate tax ID. EIN is 9-digits in U.S.
     */
    #[Optional]
    public ?string $ein;

    /**
     * Valid email address of brand support contact.
     */
    #[Optional]
    public ?string $email;

    /**
     * Entity type behind the brand. This is the form of business establishment.
     *
     * @var value-of<EntityType>|null $entityType
     */
    #[Optional(enum: EntityType::class)]
    public ?string $entityType;

    /**
     * First name of business contact.
     */
    #[Optional]
    public ?string $firstName;

    /**
     * The verification status of an active brand.
     *
     * @var value-of<BrandIdentityStatus>|null $identityStatus
     */
    #[Optional(enum: BrandIdentityStatus::class)]
    public ?string $identityStatus;

    /**
     * IP address of the browser requesting to create brand identity.
     */
    #[Optional]
    public ?string $ipAddress;

    #[Optional]
    public ?bool $isReseller;

    /**
     * Last name of business contact.
     */
    #[Optional]
    public ?string $lastName;

    /**
     * Valid phone number in e.164 international format.
     */
    #[Optional]
    public ?string $phone;

    /**
     * Postal codes. Use 5 digit zipcode for United States.
     */
    #[Optional]
    public ?string $postalCode;

    /**
     * State. Must be 2 letters code for United States.
     */
    #[Optional]
    public ?string $state;

    /**
     * (Required for public company) stock exchange.
     *
     * @var value-of<StockExchange>|null $stockExchange
     */
    #[Optional(enum: StockExchange::class)]
    public ?string $stockExchange;

    /**
     * (Required for public company) stock symbol.
     */
    #[Optional]
    public ?string $stockSymbol;

    /**
     * Street number and name.
     */
    #[Optional]
    public ?string $street;

    /**
     * Vertical or industry segment of the brand or campaign.
     *
     * @var value-of<Vertical>|null $vertical
     */
    #[Optional(enum: Vertical::class)]
    public ?string $vertical;

    /**
     * Webhook failover URL for brand status updates.
     */
    #[Optional]
    public ?string $webhookFailoverURL;

    /**
     * Webhook URL for brand status updates.
     */
    #[Optional]
    public ?string $webhookURL;

    /**
     * Brand website URL.
     */
    #[Optional]
    public ?string $website;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AltBusinessIDType|value-of<AltBusinessIDType>|null $altBusinessIDType
     * @param EntityType|value-of<EntityType>|null $entityType
     * @param BrandIdentityStatus|value-of<BrandIdentityStatus>|null $identityStatus
     * @param StockExchange|value-of<StockExchange>|null $stockExchange
     * @param Vertical|value-of<Vertical>|null $vertical
     */
    public static function with(
        ?string $altBusinessID = null,
        AltBusinessIDType|string|null $altBusinessIDType = null,
        ?string $businessContactEmail = null,
        ?string $city = null,
        ?string $companyName = null,
        ?string $country = null,
        ?string $displayName = null,
        ?string $ein = null,
        ?string $email = null,
        EntityType|string|null $entityType = null,
        ?string $firstName = null,
        BrandIdentityStatus|string|null $identityStatus = null,
        ?string $ipAddress = null,
        ?bool $isReseller = null,
        ?string $lastName = null,
        ?string $phone = null,
        ?string $postalCode = null,
        ?string $state = null,
        StockExchange|string|null $stockExchange = null,
        ?string $stockSymbol = null,
        ?string $street = null,
        Vertical|string|null $vertical = null,
        ?string $webhookFailoverURL = null,
        ?string $webhookURL = null,
        ?string $website = null,
    ): self {
        $self = new self;

        null !== $altBusinessID && $self['altBusinessID'] = $altBusinessID;
        null !== $altBusinessIDType && $self['altBusinessIDType'] = $altBusinessIDType;
        null !== $businessContactEmail && $self['businessContactEmail'] = $businessContactEmail;
        null !== $city && $self['city'] = $city;
        null !== $companyName && $self['companyName'] = $companyName;
        null !== $country && $self['country'] = $country;
        null !== $displayName && $self['displayName'] = $displayName;
        null !== $ein && $self['ein'] = $ein;
        null !== $email && $self['email'] = $email;
        null !== $entityType && $self['entityType'] = $entityType;
        null !== $firstName && $self['firstName'] = $firstName;
        null !== $identityStatus && $self['identityStatus'] = $identityStatus;
        null !== $ipAddress && $self['ipAddress'] = $ipAddress;
        null !== $isReseller && $self['isReseller'] = $isReseller;
        null !== $lastName && $self['lastName'] = $lastName;
        null !== $phone && $self['phone'] = $phone;
        null !== $postalCode && $self['postalCode'] = $postalCode;
        null !== $state && $self['state'] = $state;
        null !== $stockExchange && $self['stockExchange'] = $stockExchange;
        null !== $stockSymbol && $self['stockSymbol'] = $stockSymbol;
        null !== $street && $self['street'] = $street;
        null !== $vertical && $self['vertical'] = $vertical;
        null !== $webhookFailoverURL && $self['webhookFailoverURL'] = $webhookFailoverURL;
        null !== $webhookURL && $self['webhookURL'] = $webhookURL;
        null !== $website && $self['website'] = $website;

        return $self;
    }

    /**
     * Alternate business identifier such as DUNS, LEI, or GIIN.
     */
    public function withAltBusinessID(string $altBusinessID): self
    {
        $self = clone $this;
        $self['altBusinessID'] = $altBusinessID;

        return $self;
    }

    /**
     * An enumeration.
     *
     * @param AltBusinessIDType|value-of<AltBusinessIDType> $altBusinessIDType
     */
    public function withAltBusinessIDType(
        AltBusinessIDType|string $altBusinessIDType
    ): self {
        $self = clone $this;
        $self['altBusinessIDType'] = $altBusinessIDType;

        return $self;
    }

    /**
     * Business contact email.
     *
     * Required if `entityType` will be changed to `PUBLIC_PROFIT`. Otherwise, it is recommended to either omit this field or set it to `null`.
     */
    public function withBusinessContactEmail(string $businessContactEmail): self
    {
        $self = clone $this;
        $self['businessContactEmail'] = $businessContactEmail;

        return $self;
    }

    /**
     * City name.
     */
    public function withCity(string $city): self
    {
        $self = clone $this;
        $self['city'] = $city;

        return $self;
    }

    /**
     * (Required for Non-profit/private/public) Legal company name.
     */
    public function withCompanyName(string $companyName): self
    {
        $self = clone $this;
        $self['companyName'] = $companyName;

        return $self;
    }

    /**
     * ISO2 2 characters country code. Example: US - United States.
     */
    public function withCountry(string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * Display or marketing name of the brand.
     */
    public function withDisplayName(string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

        return $self;
    }

    /**
     * (Required for Non-profit) Government assigned corporate tax ID. EIN is 9-digits in U.S.
     */
    public function withEin(string $ein): self
    {
        $self = clone $this;
        $self['ein'] = $ein;

        return $self;
    }

    /**
     * Valid email address of brand support contact.
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * Entity type behind the brand. This is the form of business establishment.
     *
     * @param EntityType|value-of<EntityType> $entityType
     */
    public function withEntityType(EntityType|string $entityType): self
    {
        $self = clone $this;
        $self['entityType'] = $entityType;

        return $self;
    }

    /**
     * First name of business contact.
     */
    public function withFirstName(string $firstName): self
    {
        $self = clone $this;
        $self['firstName'] = $firstName;

        return $self;
    }

    /**
     * The verification status of an active brand.
     *
     * @param BrandIdentityStatus|value-of<BrandIdentityStatus> $identityStatus
     */
    public function withIdentityStatus(
        BrandIdentityStatus|string $identityStatus
    ): self {
        $self = clone $this;
        $self['identityStatus'] = $identityStatus;

        return $self;
    }

    /**
     * IP address of the browser requesting to create brand identity.
     */
    public function withIPAddress(string $ipAddress): self
    {
        $self = clone $this;
        $self['ipAddress'] = $ipAddress;

        return $self;
    }

    public function withIsReseller(bool $isReseller): self
    {
        $self = clone $this;
        $self['isReseller'] = $isReseller;

        return $self;
    }

    /**
     * Last name of business contact.
     */
    public function withLastName(string $lastName): self
    {
        $self = clone $this;
        $self['lastName'] = $lastName;

        return $self;
    }

    /**
     * Valid phone number in e.164 international format.
     */
    public function withPhone(string $phone): self
    {
        $self = clone $this;
        $self['phone'] = $phone;

        return $self;
    }

    /**
     * Postal codes. Use 5 digit zipcode for United States.
     */
    public function withPostalCode(string $postalCode): self
    {
        $self = clone $this;
        $self['postalCode'] = $postalCode;

        return $self;
    }

    /**
     * State. Must be 2 letters code for United States.
     */
    public function withState(string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }

    /**
     * (Required for public company) stock exchange.
     *
     * @param StockExchange|value-of<StockExchange> $stockExchange
     */
    public function withStockExchange(StockExchange|string $stockExchange): self
    {
        $self = clone $this;
        $self['stockExchange'] = $stockExchange;

        return $self;
    }

    /**
     * (Required for public company) stock symbol.
     */
    public function withStockSymbol(string $stockSymbol): self
    {
        $self = clone $this;
        $self['stockSymbol'] = $stockSymbol;

        return $self;
    }

    /**
     * Street number and name.
     */
    public function withStreet(string $street): self
    {
        $self = clone $this;
        $self['street'] = $street;

        return $self;
    }

    /**
     * Vertical or industry segment of the brand or campaign.
     *
     * @param Vertical|value-of<Vertical> $vertical
     */
    public function withVertical(Vertical|string $vertical): self
    {
        $self = clone $this;
        $self['vertical'] = $vertical;

        return $self;
    }

    /**
     * Webhook failover URL for brand status updates.
     */
    public function withWebhookFailoverURL(string $webhookFailoverURL): self
    {
        $self = clone $this;
        $self['webhookFailoverURL'] = $webhookFailoverURL;

        return $self;
    }

    /**
     * Webhook URL for brand status updates.
     */
    public function withWebhookURL(string $webhookURL): self
    {
        $self = clone $this;
        $self['webhookURL'] = $webhookURL;

        return $self;
    }

    /**
     * Brand website URL.
     */
    public function withWebsite(string $website): self
    {
        $self = clone $this;
        $self['website'] = $website;

        return $self;
    }
}
