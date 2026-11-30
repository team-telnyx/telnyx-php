<?php

declare(strict_types=1);

namespace Telnyx\Services\AI;

use Telnyx\AI\McpServers\McpServer;
use Telnyx\AI\McpServers\McpServerCreateParams;
use Telnyx\AI\McpServers\McpServerListParams;
use Telnyx\AI\McpServers\McpServerUpdateParams;
use Telnyx\AI\McpServers\McpStoreFieldMapping;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPaginationTopLevelArray;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\McpServersRawContract;

/**
 * @phpstan-import-type McpStoreFieldMappingShape from \Telnyx\AI\McpServers\McpStoreFieldMapping
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class McpServersRawService implements McpServersRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new MCP server configuration on your account and returns the created server.
     *
     * @param array{
     *   name: string,
     *   type: string,
     *   url: string,
     *   allowedTools?: list<string>|null,
     *   apiKeyRef?: string|null,
     *   storeFieldsAsVariables?: list<McpStoreFieldMapping|McpStoreFieldMappingShape>|null,
     *   idempotencyKey?: string,
     * }|McpServerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<McpServer>
     *
     * @throws APIException
     */
    public function create(
        array|McpServerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = McpServerCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ai/mcp_servers',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: McpServer::class,
        );
    }

    /**
     * @api
     *
     * Retrieve details for a specific MCP server.
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<McpServer>
     *
     * @throws APIException
     */
    public function retrieve(
        string $mcpServerID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/mcp_servers/%1$s', $mcpServerID],
            options: $requestOptions,
            convert: McpServer::class,
        );
    }

    /**
     * @api
     *
     * Updates the specified MCP server's configuration and returns the updated server.
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param array{
     *   id?: string,
     *   allowedTools?: list<string>|null,
     *   apiKeyRef?: string|null,
     *   createdAt?: \DateTimeInterface,
     *   name?: string,
     *   storeFieldsAsVariables?: list<McpStoreFieldMapping|McpStoreFieldMappingShape>|null,
     *   type?: string,
     *   url?: string,
     * }|McpServerUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<McpServer>
     *
     * @throws APIException
     */
    public function update(
        string $mcpServerID,
        array|McpServerUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = McpServerUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['ai/mcp_servers/%1$s', $mcpServerID],
            body: (object) $parsed,
            options: $options,
            convert: McpServer::class,
        );
    }

    /**
     * @api
     *
     * Returns a paginated list of the MCP servers configured on your account, with optional filtering by type or URL.
     *
     * @param array{
     *   pageNumber?: int, pageSize?: int, type?: string, url?: string
     * }|McpServerListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPaginationTopLevelArray<McpServer>>
     *
     * @throws APIException
     */
    public function list(
        array|McpServerListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = McpServerListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/mcp_servers',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: McpServer::class,
            page: DefaultFlatPaginationTopLevelArray::class,
        );
    }

    /**
     * @api
     *
     * Permanently deletes the specified MCP server configuration from your account.
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $mcpServerID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['ai/mcp_servers/%1$s', $mcpServerID],
            options: $requestOptions,
            convert: null,
        );
    }
}
