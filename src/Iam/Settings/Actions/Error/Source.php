<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\Error;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The part of the request that caused the error.
 *
 * @phpstan-type SourceShape = array{pointer?: string|null, value?: mixed}
 */
final class Source implements BaseModel
{
    /** @use SdkModel<SourceShape> */
    use SdkModel;

    /**
     * A JSON pointer to the field that caused the error.
     */
    #[Optional]
    public ?string $pointer;

    /**
     * The value that caused the error.
     */
    #[Optional]
    public mixed $value;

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
        ?string $pointer = null,
        mixed $value = null
    ): self {
        $self = new self;

        null !== $pointer && $self['pointer'] = $pointer;
        null !== $value && $self['value'] = $value;

        return $self;
    }

    /**
     * A JSON pointer to the field that caused the error.
     */
    public function withPointer(string $pointer): self
    {
        $self = clone $this;
        $self['pointer'] = $pointer;

        return $self;
    }

    /**
     * The value that caused the error.
     */
    public function withValue(mixed $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
