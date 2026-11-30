<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The container image to run. The image must be publicly pullable and have a `linux/amd64` variant.
 *
 * @phpstan-type ImageSpecShape = array{ref: string}
 */
final class ImageSpec implements BaseModel
{
    /** @use SdkModel<ImageSpecShape> */
    use SdkModel;

    /**
     * Image reference, e.g. `ghcr.io/acme/trainer:1.4`. The image must be publicly pullable and have a `linux/amd64` variant. The registry must be a public DNS name; IP literals, `localhost`, single-label hosts and internal registries fail with `registry_not_allowed`.
     */
    #[Required]
    public string $ref;

    /**
     * `new ImageSpec()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ImageSpec::with(ref: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ImageSpec)->withRef(...)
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
    public static function with(string $ref): self
    {
        $self = new self;

        $self['ref'] = $ref;

        return $self;
    }

    /**
     * Image reference, e.g. `ghcr.io/acme/trainer:1.4`. The image must be publicly pullable and have a `linux/amd64` variant. The registry must be a public DNS name; IP literals, `localhost`, single-label hosts and internal registries fail with `registry_not_allowed`.
     */
    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
