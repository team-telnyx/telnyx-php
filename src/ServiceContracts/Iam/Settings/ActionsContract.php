<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Settings;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams\Template;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsContract
{
    /**
     * @api
     *
     * @param Template|value-of<Template> $template
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function applyTemplate(
        Template|string $template,
        RequestOptions|array|null $requestOptions = null,
    ): ActionApplyTemplateResponse;
}
