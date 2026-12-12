<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Settings;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ActionApplyTemplateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionApplyTemplateResponse>
     *
     * @throws APIException
     */
    public function applyTemplate(
        array|ActionApplyTemplateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
