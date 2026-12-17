<?php

declare(strict_types=1);

namespace Telnyx\Services\Whatsapp;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Whatsapp\PhoneNumbersContract;
use Telnyx\Services\Whatsapp\PhoneNumbers\CallingRoutingService;
use Telnyx\Services\Whatsapp\PhoneNumbers\CallingSettingsService;
use Telnyx\Services\Whatsapp\PhoneNumbers\ConversationalComponentsService;
use Telnyx\Services\Whatsapp\PhoneNumbers\ProfileService;
use Telnyx\Whatsapp\PhoneNumbers\PhoneNumberGetConversationWindowResponse;
use Telnyx\Whatsapp\PhoneNumbers\PhoneNumberGetPhoneNumberResponse;
use Telnyx\Whatsapp\PhoneNumbers\PhoneNumberGetResponse;
use Telnyx\Whatsapp\PhoneNumbers\PhoneNumberResendVerificationParams\VerificationMethod;
use Telnyx\Whatsapp\PhoneNumbers\WhatsappPhoneResponse;

/**
 * Manage Whatsapp phone numbers.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class PhoneNumbersService implements PhoneNumbersContract
{
    /**
     * @api
     */
    public PhoneNumbersRawService $raw;

    /**
     * @api
     */
    public CallingSettingsService $callingSettings;

    /**
     * @api
     */
    public ProfileService $profile;

    /**
     * @api
     */
    public ConversationalComponentsService $conversationalComponents;

    /**
     * @api
     */
    public CallingRoutingService $callingRouting;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PhoneNumbersRawService($client);
        $this->callingSettings = new CallingSettingsService($client);
        $this->profile = new ProfileService($client);
        $this->conversationalComponents = new ConversationalComponentsService($client);
        $this->callingRouting = new CallingRoutingService($client);
    }

    /**
     * @api
     *
     * Retrieve a list of the phone numbers registered for WhatsApp on your account.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<WhatsappPhoneResponse>
     *
     * @throws APIException
     */
    public function list(
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a phone number's WhatsApp registration from your account.
     *
     * @param string $phoneNumber Phone number (E.164 format)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $phoneNumber,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($phoneNumber, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve a list of the phone numbers registered for WhatsApp on your account.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function get(
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): PhoneNumberGetResponse {
        $params = array_filter(
            [
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->get(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Resend the verification code for a phone number that is being registered with WhatsApp.
     *
     * @param string $phoneNumber Phone number (E.164 format)
     * @param VerificationMethod|value-of<VerificationMethod> $verificationMethod
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function resendVerification(
        string $phoneNumber,
        VerificationMethod|string $verificationMethod = 'sms',
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = ['verificationMethod' => $verificationMethod];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->resendVerification($phoneNumber, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns whether the 24-hour conversation window is currently open for a given source/destination pair. If window_active is false, only template messages may be sent.
     *
     * @param string $phoneNumber Phone number (E.164 format)
     * @param string $destinationNumber Destination phone number in E.164 format
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveConversationWindow(
        string $phoneNumber,
        string $destinationNumber,
        RequestOptions|array|null $requestOptions = null,
    ): PhoneNumberGetConversationWindowResponse {
        $params = ['destinationNumber' => $destinationNumber];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveConversationWindow($phoneNumber, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one WhatsApp phone number linked to the authenticated Telnyx account. For a coexistence number in the `syncing` state, the response includes `sync_progress`.
     *
     * @param string $phoneNumber Phone number (E.164 format)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrievePhoneNumber(
        string $phoneNumber,
        RequestOptions|array|null $requestOptions = null
    ): PhoneNumberGetPhoneNumberResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrievePhoneNumber($phoneNumber, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Submit the verification code to complete WhatsApp registration of a phone number.
     *
     * @param string $phoneNumber Phone number (E.164 format)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function verify(
        string $phoneNumber,
        string $code,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = ['code' => $code];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->verify($phoneNumber, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
