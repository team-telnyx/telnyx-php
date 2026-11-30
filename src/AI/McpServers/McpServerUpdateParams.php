<?php

declare(strict_types=1);

namespace Telnyx\AI\McpServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Updates the specified MCP server's configuration and returns the updated server.
 *
 * @see Telnyx\Services\AI\McpServersService::update()
 *
 * @phpstan-import-type McpStoreFieldMappingShape from \Telnyx\AI\McpServers\McpStoreFieldMapping
 *
 * @phpstan-type McpServerUpdateParamsShape = array{
 *   id?: string|null,
 *   allowedTools?: list<string>|null,
 *   apiKeyRef?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   name?: string|null,
 *   storeFieldsAsVariables?: list<McpStoreFieldMapping|McpStoreFieldMappingShape>|null,
 *   type?: string|null,
 *   url?: string|null,
 * }
 */
final class McpServerUpdateParams implements BaseModel
{
    /** @use SdkModel<McpServerUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $id;

    /** @var list<string>|null $allowedTools */
    #[Optional('allowed_tools', list: 'string', nullable: true)]
    public ?array $allowedTools;

    #[Optional('api_key_ref', nullable: true)]
    public ?string $apiKeyRef;

    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    #[Optional]
    public ?string $name;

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

    #[Optional]
    public ?string $type;

    #[Optional]
    public ?string $url;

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
        array|Omitted|null $allowedTools = Omitted::VALUE,
        string|Omitted|null $apiKeyRef = Omitted::VALUE,
        array|Omitted|null $storeFieldsAsVariables = Omitted::VALUE,
        ?string $id = null,
        ?\DateTimeInterface $createdAt = null,
        ?string $name = null,
        ?string $type = null,
        ?string $url = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        Omitted::VALUE !== $allowedTools && $self['allowedTools'] = $allowedTools;
        Omitted::VALUE !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $name && $self['name'] = $name;
        Omitted::VALUE !== $storeFieldsAsVariables && $self['storeFieldsAsVariables'] = $storeFieldsAsVariables;
        null !== $type && $self['type'] = $type;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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
}
