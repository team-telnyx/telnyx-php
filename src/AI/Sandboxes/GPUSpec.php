<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The GPU type and count to rent. Only types listed by `GET /ai/sandbox-gpu-types` are accepted, with a count from their `allowed_counts`; anything else fails with `resources_not_allowed`. Currently each type lists one count, so the sandbox gets a whole node of that type.
 *
 * @phpstan-type GPUSpecShape = array{count: int, type: string}
 */
final class GPUSpec implements BaseModel
{
    /** @use SdkModel<GPUSpecShape> */
    use SdkModel;

    /**
     * A count from the type's `allowed_counts`. Currently that's the node's GPU count, so the sandbox rents a whole node.
     */
    #[Required]
    public int $count;

    /**
     * GPU type, e.g. `B300`.
     */
    #[Required]
    public string $type;

    /**
     * `new GPUSpec()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GPUSpec::with(count: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GPUSpec)->withCount(...)->withType(...)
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
    public static function with(int $count, string $type): self
    {
        $self = new self;

        $self['count'] = $count;
        $self['type'] = $type;

        return $self;
    }

    /**
     * A count from the type's `allowed_counts`. Currently that's the node's GPU count, so the sandbox rents a whole node.
     */
    public function withCount(int $count): self
    {
        $self = clone $this;
        $self['count'] = $count;

        return $self;
    }

    /**
     * GPU type, e.g. `B300`.
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
