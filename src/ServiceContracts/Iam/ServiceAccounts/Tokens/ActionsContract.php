<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsContract
{
    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function activate(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse;

    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deactivate(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse;
}
