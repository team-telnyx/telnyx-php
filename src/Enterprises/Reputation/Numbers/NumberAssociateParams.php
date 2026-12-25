<?php

declare(strict_types=1);

namespace Telnyx\Enterprises\Reputation\Numbers;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Add up to 100 phone numbers to reputation monitoring on this enterprise. Each must be in E.164 format (`+1NPANXXXXXX` for US/CA). A number in your Telnyx phone-number inventory is accepted as `source: telnyx`; a number that is not is treated as hosted with another provider and must meet the requirements below.
 *
 * **Prerequisite**: reputation must already be enabled on this enterprise (see `POST .../reputation`).
 *
 * **Pricing:** This is a billable action. See https://telnyx.com/pricing/numbers for current pricing.
 *
 * A phone number that is not in your Telnyx inventory is treated as a number hosted with another provider (`source: external`). It must be a US local number, and the enterprise's ownership proof must be approved first (`POST /enterprises/{enterprise_id}/reputation/external_verification`); otherwise the request fails with a 400 whose `detail` contains `external_verification_required`. Once the ownership proof is approved, numbers hosted with another provider are still rejected while the reputation settings report `loa_resign_required: true`: a 400 whose per-number `detail` has the form `+13127367000: loa_resign_required: ...` (the `external_verification_required` check runs first, so an unapproved proof is reported as that instead). To clear it, render the current form (`GET .../reputation/loa` for its `template_version`, `POST .../reputation/loa` for the PDF), sign and upload it to the Documents API, then `PATCH .../reputation/loa` with the new `loa_document_id` and `loa_template_version`. The request is atomic, so one rejected number fails the whole request; Telnyx-hosted numbers are only affected when the same request also contains external numbers. Ownership of such numbers is checked every day.
 *
 * @see Telnyx\Services\Enterprises\Reputation\NumbersService::associate()
 *
 * @phpstan-type NumberAssociateParamsShape = array{phoneNumbers: list<string>}
 */
final class NumberAssociateParams implements BaseModel
{
    /** @use SdkModel<NumberAssociateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * 1–100 phone numbers in E.164 format with a leading `+`.
     *
     * @var list<string> $phoneNumbers
     */
    #[Required('phone_numbers', list: 'string')]
    public array $phoneNumbers;

    /**
     * `new NumberAssociateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * NumberAssociateParams::with(phoneNumbers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new NumberAssociateParams)->withPhoneNumbers(...)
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
     * @param list<string> $phoneNumbers
     */
    public static function with(array $phoneNumbers): self
    {
        $self = new self;

        $self['phoneNumbers'] = $phoneNumbers;

        return $self;
    }

    /**
     * 1–100 phone numbers in E.164 format with a leading `+`.
     *
     * @param list<string> $phoneNumbers
     */
    public function withPhoneNumbers(array $phoneNumbers): self
    {
        $self = clone $this;
        $self['phoneNumbers'] = $phoneNumbers;

        return $self;
    }
}
