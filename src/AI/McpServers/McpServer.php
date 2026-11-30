<?php

declare(strict_types=1);

namespace Telnyx\AI\McpServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-import-type McpStoreFieldMappingShape from \Telnyx\AI\McpServers\McpStoreFieldMapping
 *
 * @phpstan-type McpServerShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   name: string,
 *   type: string,
 *   url: string,
 *   allowedTools?: list<string>|null,
 *   apiKeyRef?: string|null,
 *   storeFieldsAsVariables?: list<McpStoreFieldMapping|McpStoreFieldMappingShape>|null,
 * }
 */
final class McpServer implements BaseModel
{
    /** @use SdkModel<McpServerShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required]
    public string $name;

    #[Required]
    public string $type;

    #[Required]
    public string $url;

    /** @var list<string>|null $allowedTools */
    #[Optional('allowed_tools', list: 'string', nullable: true)]
    public ?array $allowedTools;

    #[Optional('api_key_ref', nullable: true)]
    public ?string $apiKeyRef;

    /**
     * Store fields of this server's tool results as dynamic variables, like a webhook tool's `store_fields_as_variables`. Each entry names the MCP tool, the dynamic variable, and a dot-separated path into the tool's JSON result (read from its text content). A missing path or a non-JSON result leaves the variable unset; the tool result the assistant receives is unchanged. Variable names starting with `telnyx_` are reserved. Applies to voice conversations.
     *
     * @var list<McpStoreFieldMapping>|null $storeFieldsAsVariables
     */
    #[Optional(
        'store_fields_as_variables',
        list: McpStoreFieldMapping::class,
        nullable: true,
    )]
    public ?array $storeFieldsAsVariables;

    /**
     * `new McpServer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * McpServer::with(id: ..., createdAt: ..., name: ..., type: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new McpServer)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withName(...)
     *   ->withType(...)
     *   ->withURL(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|Omitted|null $allowedTools
     * @param list<McpStoreFieldMapping|McpStoreFieldMappingShape>|Omitted|null $storeFieldsAsVariables
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        string $name,
        string $type,
        string $url,
        array|Omitted|null $allowedTools = Omitted::VALUE,
        string|Omitted|null $apiKeyRef = Omitted::VALUE,
        array|Omitted|null $storeFieldsAsVariables = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['name'] = $name;
        $self['type'] = $type;
        $self['url'] = $url;

        Omitted::VALUE !== $allowedTools && $self['allowedTools'] = $allowedTools;
        Omitted::VALUE !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        Omitted::VALUE !== $storeFieldsAsVariables && $self['storeFieldsAsVariables'] = $storeFieldsAsVariables;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * @param list<string>|null $allowedTools
     */
    public function withAllowedTools(?array $allowedTools): self
    {
        $self = clone $this;
        $self['allowedTools'] = $allowedTools;

        return $self;
    }

    public function withAPIKeyRef(?string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * Store fields of this server's tool results as dynamic variables, like a webhook tool's `store_fields_as_variables`. Each entry names the MCP tool, the dynamic variable, and a dot-separated path into the tool's JSON result (read from its text content). A missing path or a non-JSON result leaves the variable unset; the tool result the assistant receives is unchanged. Variable names starting with `telnyx_` are reserved. Applies to voice conversations.
     *
     * @param list<McpStoreFieldMapping|McpStoreFieldMappingShape>|null $storeFieldsAsVariables
     */
    public function withStoreFieldsAsVariables(
        ?array $storeFieldsAsVariables
    ): self {
        $self = clone $this;
        $self['storeFieldsAsVariables'] = $storeFieldsAsVariables;

        return $self;
    }
}
