<?php

declare(strict_types=1);

namespace Telnyx\Iam\Actions\IamAction;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type EndpointShape = array{method: string|null, path: string}
 */
final class Endpoint implements BaseModel
{
    /** @use SdkModel<EndpointShape> */
    use SdkModel;

    /**
     * The HTTP method of the operation, or `null` when the route accepts every method.
     */
    #[Required]
    public ?string $method;

    /**
     * The path of the operation, with its parameters in braces. A route that matches a path prefix or a pattern shows the prefix or the pattern.
     */
    #[Required]
    public string $path;

    /**
     * `new Endpoint()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Endpoint::with(method: ..., path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Endpoint)->withMethod(...)->withPath(...)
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
    public static function with(?string $method, string $path): self
    {
        $self = new self;

        $self['method'] = $method;
        $self['path'] = $path;

        return $self;
    }

    /**
     * The HTTP method of the operation, or `null` when the route accepts every method.
     */
    public function withMethod(?string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }

    /**
     * The path of the operation, with its parameters in braces. A route that matches a path prefix or a pattern shows the prefix or the pattern.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }
}
