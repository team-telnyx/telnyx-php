<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Settings;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams\Template;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Settings\ActionsContract;

/**
 * Whether the organization has enabled IAM.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsService implements ActionsContract
{
    /**
     * @api
     */
    public ActionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ActionsRawService($client);
    }

    /**
     * @api
     *
     * Organization owner only. Seeds an empty guardrail, denies v2_api_key authentication on regular IAM requests, denies API-key creation, and sets the SAT lifetime cap to exactly 90 days. Preserves IAM enablement and API-key rules. Existing tokens and IAM-exempt routes are unchanged. Steps persist independently; on failure earlier successes remain and later steps are skipped. Repeating the request reuses existing statements.
     *
     * @param Template|value-of<Template> $template
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function applyTemplate(
        Template|string $template,
        RequestOptions|array|null $requestOptions = null
    ): ActionApplyTemplateResponse {
        $params = ['template' => $template];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->applyTemplate(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
