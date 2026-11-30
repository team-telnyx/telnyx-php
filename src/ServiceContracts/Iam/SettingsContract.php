<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SettingsContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): IamSettingsResponse;

    /**
     * @api
     *
     * @param bool $enabled `true` enables IAM for the organization, and `false` disables it
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function patchAll(
        ?bool $enabled = null,
        RequestOptions|array|null $requestOptions = null
    ): IamSettingsResponse;
}
