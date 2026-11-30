<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\APIKeys;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsContract
{
    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function activate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse;

    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse;
}
