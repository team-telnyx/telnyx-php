<?php

declare(strict_types=1);

namespace Telnyx\AI\McpServers;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type McpStoreFieldMappingShape = array{
 *   name: string, toolName: string, valuePath: string
 * }
 */
final class McpStoreFieldMapping implements BaseModel
{
    /** @use SdkModel<McpStoreFieldMappingShape> */
    use SdkModel;

    /**
     * Dynamic variable to store the value in. Letters, digits, `.`, `_` and `-` only; must not start with `telnyx_`.
     */
    #[Required]
    public string $name;

    /**
     * Name of the MCP tool whose result the field is read from.
     */
    #[Required('tool_name')]
    public string $toolName;

    /**
     * Dot-separated path into the tool's JSON result. A numeric segment indexes an array, e.g. `orders.0.id`.
     */
    #[Required('value_path')]
    public string $valuePath;

    /**
     * `new McpStoreFieldMapping()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * McpStoreFieldMapping::with(name: ..., toolName: ..., valuePath: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new McpStoreFieldMapping)->withName(...)->withToolName(...)->withValuePath(...)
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
     */
    public static function with(
        string $name,
        string $toolName,
        string $valuePath
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['toolName'] = $toolName;
        $self['valuePath'] = $valuePath;

        return $self;
    }

    /**
     * Dynamic variable to store the value in. Letters, digits, `.`, `_` and `-` only; must not start with `telnyx_`.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Name of the MCP tool whose result the field is read from.
     */
    public function withToolName(string $toolName): self
    {
        $self = clone $this;
        $self['toolName'] = $toolName;

        return $self;
    }

    /**
     * Dot-separated path into the tool's JSON result. A numeric segment indexes an array, e.g. `orders.0.id`.
     */
    public function withValuePath(string $valuePath): self
    {
        $self = clone $this;
        $self['valuePath'] = $valuePath;

        return $self;
    }
}
