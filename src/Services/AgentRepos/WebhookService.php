<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos;

use Telnyx\AgentRepos\Webhook\WebhookDeliverResponse;
use Telnyx\AgentRepos\Webhook\WebhookListResponse;
use Telnyx\AgentRepos\Webhook\WebhookNewResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\WebhookContract;

/**
 * Push and import events, and their signed webhook delivery.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class WebhookService implements WebhookContract
{
    /**
     * @api
     */
    public WebhookRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WebhookRawService($client);
    }

    /**
     * @api
     *
     * Stores where the organization wants its events sent. The url must be an absolute https URL and the secret 16 to 256 characters. The secret is required on every put.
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
    ): WebhookNewResponse {
        $params = array_filter(
            [
                'secret' => $secret,
                'url' => $url,
                'enabled' => $enabled ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns where the organization wants its events sent. The signing secret itself is never in an answer; secret_set says that one is stored.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): WebhookListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes the organization's webhook record. Succeeds also when there is none. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAll(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Runs one delivery pass of the organization's recorded events to its webhook, at most 100 events. Reads no request body.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deliver(
        RequestOptions|array|null $requestOptions = null
    ): WebhookDeliverResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deliver(requestOptions: $requestOptions);

        return $response->parse();
    }
}
