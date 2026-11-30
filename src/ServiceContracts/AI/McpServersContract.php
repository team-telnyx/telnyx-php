<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI;

use Telnyx\AI\McpServers\McpServer;
use Telnyx\AI\McpServers\McpStoreFieldMapping;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPaginationTopLevelArray;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type McpStoreFieldMappingShape from \Telnyx\AI\McpServers\McpStoreFieldMapping
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface McpServersContract
{
    /**
     * @api
     *
     * @param string $name Body param
     * @param string $type Body param
     * @param string $url Body param
     * @param list<string>|Omitted|null $allowedTools Body param
     * @param string|Omitted|null $apiKeyRef Body param
     * @param list<McpStoreFieldMapping|McpStoreFieldMappingShape>|Omitted|null $storeFieldsAsVariables Body param: Store fields of this server's tool results as dynamic variables, like a webhook tool's `store_fields_as_variables`. Each entry names the MCP tool, the dynamic variable, and a dot-separated path into the tool's JSON result (read from its text content). A missing path or a non-JSON result leaves the variable unset; the tool result the assistant receives is unchanged. Variable names starting with `telnyx_` are reserved. Applies to voice conversations.
     * @param string $idempotencyKey Header param: Optional opaque, unquoted key for safely retrying the same logical request. Keys must contain 1 to 255 letters, numbers, hyphens, or underscores. Generate a unique UUID v4 for each operation and reuse it only when retrying that operation with the same request. Invalid headers—including duplicate, empty, malformed, or overlong values—return 400 with error code 10015. A request already in progress with the same key returns 409; reusing the key with a different request returns 422. Only successful responses are replayed, for up to 24 hours. Do not include sensitive data in the key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string $type,
        string $url,
        array|Omitted|null $allowedTools = Omitted::VALUE,
        string|Omitted|null $apiKeyRef = Omitted::VALUE,
        array|Omitted|null $storeFieldsAsVariables = Omitted::VALUE,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): McpServer;

    /**
     * @api
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $mcpServerID,
        RequestOptions|array|null $requestOptions = null
    ): McpServer;

    /**
     * @api
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param list<string>|Omitted|null $allowedTools
     * @param list<McpStoreFieldMapping|McpStoreFieldMappingShape>|Omitted|null $storeFieldsAsVariables Store fields of this server's tool results as dynamic variables, like a webhook tool's `store_fields_as_variables`. Each entry names the MCP tool, the dynamic variable, and a dot-separated path into the tool's JSON result (read from its text content). A missing path or a non-JSON result leaves the variable unset; the tool result the assistant receives is unchanged. Variable names starting with `telnyx_` are reserved. Applies to voice conversations.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $mcpServerID,
        ?string $id = null,
        array|Omitted|null $allowedTools = Omitted::VALUE,
        string|Omitted|null $apiKeyRef = Omitted::VALUE,
        ?\DateTimeInterface $createdAt = null,
        ?string $name = null,
        array|Omitted|null $storeFieldsAsVariables = Omitted::VALUE,
        ?string $type = null,
        ?string $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): McpServer;

    /**
     * @api
     *
     * @param int $pageNumber page number to retrieve (1-based)
     * @param int $pageSize number of items to return per page
     * @param string $type filter results by type
     * @param string $url filter results by url
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPaginationTopLevelArray<McpServer>
     *
     * @throws APIException
     */
    public function list(
        int $pageNumber = 1,
        int $pageSize = 20,
        ?string $type = null,
        ?string $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPaginationTopLevelArray;

    /**
     * @api
     *
     * @param string $mcpServerID unique identifier of the mcp server
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $mcpServerID,
        RequestOptions|array|null $requestOptions = null
    ): mixed;
}
