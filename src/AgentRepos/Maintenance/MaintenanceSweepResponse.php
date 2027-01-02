<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Maintenance;

use Telnyx\AI\Assistants\Tests\TestSuites\Runs\Meta;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MetaShape from \Telnyx\AI\Assistants\Tests\TestSuites\Runs\Meta
 *
 * @phpstan-type MaintenanceSweepResponseShape = array{
 *   data: mixed, meta?: null|Meta|MetaShape
 * }
 */
final class MaintenanceSweepResponse implements BaseModel
{
    /** @use SdkModel<MaintenanceSweepResponseShape> */
    use SdkModel;

    #[Required]
    public mixed $data;

    #[Optional]
    public ?Meta $meta;

    /**
     * `new MaintenanceSweepResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MaintenanceSweepResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MaintenanceSweepResponse)->withData(...)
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
     * @param Meta|MetaShape|null $meta
     */
    public static function with(mixed $data, Meta|array|null $meta = null): self
    {
        $self = new self;

        $self['data'] = $data;

        null !== $meta && $self['meta'] = $meta;

        return $self;
    }

    public function withData(mixed $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param Meta|MetaShape $meta
     */
    public function withMeta(Meta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
