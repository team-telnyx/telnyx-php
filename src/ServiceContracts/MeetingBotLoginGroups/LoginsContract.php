<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\MeetingBotLoginGroups;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\Logins\LoginNewResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface LoginsContract
{
    /**
     * @api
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
    ): LoginNewResponse;

    /**
     * @api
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
    ): mixed;
}
