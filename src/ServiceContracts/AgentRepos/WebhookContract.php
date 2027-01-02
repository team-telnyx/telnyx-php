<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Webhook\WebhookDeliverResponse;
use Telnyx\AgentRepos\Webhook\WebhookListResponse;
use Telnyx\AgentRepos\Webhook\WebhookNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface WebhookContract
{
    /**
     * @api
     *
     * @param string $secret the signing secret, 16 to 256 characters
     * @param string $url where events are delivered; an absolute https URL
     * @param bool $enabled Whether delivery is enabled. Defaults to false.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $secret,
        string $url,
        ?bool $enabled = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebhookNewResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): WebhookListResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deliver(
        RequestOptions|array|null $requestOptions = null
    ): WebhookDeliverResponse;
}
