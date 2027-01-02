<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Webhook\WebhookCreateParams;
use Telnyx\AgentRepos\Webhook\WebhookDeliverResponse;
use Telnyx\AgentRepos\Webhook\WebhookListResponse;
use Telnyx\AgentRepos\Webhook\WebhookNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\WebhookRawContract;

/**
 * Push and import events, and their signed webhook delivery.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class WebhookRawService implements WebhookRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Stores where the organization wants its events sent. The url must be an absolute https URL and the secret 16 to 256 characters. The secret is required on every put.
     *
     * @param array{
     *   secret: string, url: string, enabled?: bool
     * }|WebhookCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|WebhookCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: 'agent_repos/webhook',
            body: (object) $parsed,
            options: $options,
            convert: WebhookNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns where the organization wants its events sent. The signing secret itself is never in an answer; secret_set says that one is stored.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'agent_repos/webhook',
            options: $requestOptions,
            convert: WebhookListResponse::class,
        );
    }

    /**
     * @api
     *
     * Removes the organization's webhook record. Succeeds also when there is none. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: 'agent_repos/webhook',
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Runs one delivery pass of the organization's recorded events to its webhook, at most 100 events. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookDeliverResponse>
     *
     * @throws APIException
     */
    public function deliver(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'agent_repos/webhook/deliver',
            options: $requestOptions,
            convert: WebhookDeliverResponse::class,
        );
    }
}
