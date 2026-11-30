<?php

declare(strict_types=1);

namespace Telnyx\AI\AIGetSandboxAccessResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Whether Sandboxes is enabled for your organization.
 *
 * @phpstan-type DataShape = array{whitelisted: bool}
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * `true` when Sandboxes is enabled for your organization. Account verification, quotas and disabling (`sandboxes_disabled`, `sandbox_creation_paused`) still apply.
     */
    #[Required]
    public bool $whitelisted;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(whitelisted: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withWhitelisted(...)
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
    public static function with(bool $whitelisted): self
    {
        $self = new self;

        $self['whitelisted'] = $whitelisted;

        return $self;
    }

    /**
     * `true` when Sandboxes is enabled for your organization. Account verification, quotas and disabling (`sandboxes_disabled`, `sandbox_creation_paused`) still apply.
     */
    public function withWhitelisted(bool $whitelisted): self
    {
        $self = clone $this;
        $self['whitelisted'] = $whitelisted;

        return $self;
    }
}
