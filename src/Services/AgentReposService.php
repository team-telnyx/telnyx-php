<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\AgentRepos\AgentRepoGetEventsResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentReposContract;
use Telnyx\Services\AgentRepos\MaintenanceService;
use Telnyx\Services\AgentRepos\NamespacesService;
use Telnyx\Services\AgentRepos\StorageService;
use Telnyx\Services\AgentRepos\UsageService;
use Telnyx\Services\AgentRepos\WebhookService;

/**
 * Push and import events, and their signed webhook delivery.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AgentReposService implements AgentReposContract
{
    /**
     * @api
     */
    public AgentReposRawService $raw;

    /**
     * @api
     */
    public MaintenanceService $maintenance;

    /**
     * @api
     */
    public NamespacesService $namespaces;

    /**
     * @api
     */
    public StorageService $storage;

    /**
     * @api
     */
    public UsageService $usage;

    /**
     * @api
     */
    public WebhookService $webhook;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AgentReposRawService($client);
        $this->maintenance = new MaintenanceService($client);
        $this->namespaces = new NamespacesService($client);
        $this->storage = new StorageService($client);
        $this->usage = new UsageService($client);
        $this->webhook = new WebhookService($client);
    }

    /**
     * @api
     *
     * Returns the organization's events oldest first, paged with a cursor. limit is 1 to 200 and defaults to 50.
     *
     * @param string $cursor the next_cursor of the previous answer, to read the next page
     * @param int $limit How many events to return, from 1 to 200. Defaults to 50.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveEvents(
        ?string $cursor = null,
        int $limit = 50,
        RequestOptions|array|null $requestOptions = null,
    ): AgentRepoGetEventsResponse {
        $params = array_filter(
            ['cursor' => $cursor ?? Omitted::VALUE, 'limit' => $limit],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveEvents(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
