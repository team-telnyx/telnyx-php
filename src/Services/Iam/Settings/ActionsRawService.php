<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Settings;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams\Template;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Settings\ActionsRawContract;

/**
 * Whether the organization has enabled IAM.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsRawService implements ActionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Organization owner only. Seeds an empty guardrail, denies v2_api_key authentication on regular IAM requests, denies API-key creation, and sets the SAT lifetime cap to exactly 90 days. Preserves IAM enablement and API-key rules. Existing tokens and IAM-exempt routes are unchanged. Steps persist independently; on failure earlier successes remain and later steps are skipped. Repeating the request reuses existing statements.
     *
     * @param array{
     *   template: Template|value-of<Template>
     * }|ActionApplyTemplateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionApplyTemplateResponse>
     *
     * @throws APIException
     */
    public function applyTemplate(
        array|ActionApplyTemplateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionApplyTemplateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/settings/actions/apply_template',
            body: (object) $parsed,
            options: $options,
            convert: ActionApplyTemplateResponse::class,
        );
    }
}
