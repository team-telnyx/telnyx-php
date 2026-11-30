<?php

declare(strict_types=1);

namespace Telnyx\AI\AIGetSandboxGPUTypesResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One billed unit.
 *
 * @phpstan-type PriceShape = array{
 *   amount: string, currency: string, sku: string, unit: string
 * }
 */
final class Price implements BaseModel
{
    /** @use SdkModel<PriceShape> */
    use SdkModel;

    /**
     * Price per unit, as a decimal string.
     */
    #[Required]
    public string $amount;

    /**
     * ISO 4217 currency code, e.g. `USD`.
     */
    #[Required]
    public string $currency;

    /**
     * Billing SKU, e.g. `sandbox.node.b300`.
     */
    #[Required]
    public string $sku;

    /**
     * Billing unit, e.g. `node-second`.
     */
    #[Required]
    public string $unit;

    /**
     * `new Price()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Price::with(amount: ..., currency: ..., sku: ..., unit: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Price)->withAmount(...)->withCurrency(...)->withSKU(...)->withUnit(...)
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
        string $amount,
        string $currency,
        string $sku,
        string $unit
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['currency'] = $currency;
        $self['sku'] = $sku;
        $self['unit'] = $unit;

        return $self;
    }

    /**
     * Price per unit, as a decimal string.
     */
    public function withAmount(string $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * ISO 4217 currency code, e.g. `USD`.
     */
    public function withCurrency(string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Billing SKU, e.g. `sandbox.node.b300`.
     */
    public function withSKU(string $sku): self
    {
        $self = clone $this;
        $self['sku'] = $sku;

        return $self;
    }

    /**
     * Billing unit, e.g. `node-second`.
     */
    public function withUnit(string $unit): self
    {
        $self = clone $this;
        $self['unit'] = $unit;

        return $self;
    }
}
