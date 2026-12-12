<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\IamServiceAccountTokenRules;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\Iam\Settings\IamV2APIKeyRules;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type IamServiceAccountTokenRulesShape from \Telnyx\Iam\Settings\IamServiceAccountTokenRules
 * @phpstan-import-type IamV2APIKeyRulesShape from \Telnyx\Iam\Settings\IamV2APIKeyRules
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
     * @param IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape $serviceAccountTokenRules
     * @param IamV2APIKeyRules|IamV2APIKeyRulesShape $v2APIKeyRules
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function patchAll(
        ?bool $enabled = null,
        IamServiceAccountTokenRules|array|null $serviceAccountTokenRules = null,
        IamV2APIKeyRules|array|null $v2APIKeyRules = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamSettingsResponse;
}
