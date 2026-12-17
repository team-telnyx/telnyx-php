<?php

declare(strict_types=1);

namespace Telnyx\Services\MeetingBotLoginGroups;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\MeetingBotLoginGroups\Logins\LoginNewResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\MeetingBotLoginGroups\LoginsContract;

/**
 * Manage the customer-owned Google Meet and Teams accounts that signed-in bots join as.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class LoginsService implements LoginsContract
{
    /**
     * @api
     */
    public LoginsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new LoginsRawService($client);
    }

    /**
     * @api
     *
     * Add a bot account to a login group, or replace the secret of an address already in the group. Teams logins take `email` and `password`; Google Meet logins take `email`, `certificate`, and `private_key`. Secrets are stored encrypted and never returned. A group holds up to 100 logins.
     *
     * @param string $id login group ID
     * @param string $email google Workspace user address
     * @param string $password The account's password, on a single line. The account must not require multi-factor authentication.
     * @param string $certificate PEM X.509 certificate uploaded as the verification certificate of the Workspace single sign-on profile.
     * @param string $privateKey PEM RSA private key matching `certificate`, used to sign the SAML response for this user
     * @param string $workspaceDomain Workspace domain used as the SAML issuer. Defaults to the domain of `email`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $id,
        string $email,
        string $password,
        string $certificate,
        string $privateKey,
        ?string $workspaceDomain = null,
        RequestOptions|array|null $requestOptions = null,
    ): LoginNewResponse {
        $params = array_filter(
            [
                'email' => $email,
                'password' => $password,
                'certificate' => $certificate,
                'privateKey' => $privateKey,
                'workspaceDomain' => $workspaceDomain ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove one bot account from a login group.
     *
     * @param string $loginID login ID
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $loginID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($loginID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
