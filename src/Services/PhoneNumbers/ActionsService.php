<?php

declare(strict_types=1);

namespace Telnyx\Services\PhoneNumbers;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\PhoneNumbers\Actions\ActionChangeBundleStatusResponse;
use Telnyx\PhoneNumbers\Actions\ActionEnableEmergencyResponse;
use Telnyx\PhoneNumbers\Actions\ActionUpdateDisablePidfloMimeResponse;
use Telnyx\PhoneNumbers\Actions\ActionUpdateEnablePidfloMimeResponse;
use Telnyx\PhoneNumbers\Actions\ActionVerifyOwnershipResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\PhoneNumbers\ActionsContract;

/**
 * Configure your phone numbers.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsService implements ActionsContract
{
    /**
     * @api
     */
    public ActionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ActionsRawService($client);
    }

    /**
     * @api
     *
     * Adds the specified phone number to a bundle or removes it from a bundle according to the requested status change. The response contains the phone number with its updated bundle state.
     *
     * @param string $id identifies the resource
     * @param string|null $bundleID The new bundle_id setting for the number. If you are assigning the number to a bundle, this is the unique ID of the bundle you wish to use. If you are removing the number from a bundle, this must be null. You cannot assign a number from one bundle to another directly. You must first remove it from a bundle, and then assign it to a new bundle.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function changeBundleStatus(
        string $id,
        ?string $bundleID,
        RequestOptions|array|null $requestOptions = null,
    ): ActionChangeBundleStatusResponse {
        $params = array_filter(
            ['bundleID' => $bundleID ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->changeBundleStatus($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Associates emergency-service settings with the specified phone number. The operation returns the updated phone-number configuration when completed immediately or an accepted state when processing continues asynchronously.
     *
     * @param string $id identifies the resource
     * @param string $emergencyAddressID identifies the address to be used with emergency services
     * @param bool $emergencyEnabled indicates whether to enable emergency services on this number
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enableEmergency(
        string $id,
        string $emergencyAddressID,
        bool $emergencyEnabled,
        RequestOptions|array|null $requestOptions = null,
    ): ActionEnableEmergencyResponse {
        $params = [
            'emergencyAddressID' => $emergencyAddressID,
            'emergencyEnabled' => $emergencyEnabled,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enableEmergency($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Disable dynamic emergency calling with PIDF-LO MIME on this phone number. If standard emergency calling is active, its registered address and configuration stay in effect. Send the request without a body.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateDisablePidfloMime(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionUpdateDisablePidfloMimeResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateDisablePidfloMime($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Enable dynamic emergency calling so the caller can supply a location in a PIDF-LO MIME attachment in the SIP INVITE. The account must have accepted the emergency calling terms, and the number must be eligible for updates. Numbers using Operator Connect dynamic emergency calling are ineligible. Standard emergency calling can remain active. Send the request without a body.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateEnablePidfloMime(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionUpdateEnablePidfloMimeResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateEnablePidfloMime($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Verifies ownership of the provided phone numbers and returns a mapping of numbers to their IDs, plus a list of numbers not found in the account.
     *
     * @param list<string> $phoneNumbers Array of phone numbers to verify ownership for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function verifyOwnership(
        array $phoneNumbers,
        RequestOptions|array|null $requestOptions = null
    ): ActionVerifyOwnershipResponse {
        $params = ['phoneNumbers' => $phoneNumbers];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->verifyOwnership(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
