<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Settings\Actions\Error\Meta;
use Telnyx\Iam\Settings\Actions\Error\Source;

/**
 * @phpstan-import-type MetaShape from \Telnyx\Iam\Settings\Actions\Error\Meta
 * @phpstan-import-type SourceShape from \Telnyx\Iam\Settings\Actions\Error\Source
 *
 * @phpstan-type ErrorShape = array{
 *   code: string,
 *   title: string,
 *   detail?: string|null,
 *   meta?: null|Meta|MetaShape,
 *   source?: null|Source|SourceShape,
 * }
 */
final class Error implements BaseModel
{
    /** @use SdkModel<ErrorShape> */
    use SdkModel;

    /**
     * The Telnyx error code.
     */
    #[Required]
    public string $code;

    /**
     * A short summary of the error.
     */
    #[Required]
    public string $title;

    /**
     * What went wrong.
     */
    #[Optional]
    public ?string $detail;

    #[Optional]
    public ?Meta $meta;

    /**
     * The part of the request that caused the error.
     */
    #[Optional]
    public ?Source $source;

    /**
     * `new Error()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Error::with(code: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Error)->withCode(...)->withTitle(...)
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
     * @param Source|SourceShape|null $source
     */
    public static function with(
        string $code,
        string $title,
        ?string $detail = null,
        Meta|array|null $meta = null,
        Source|array|null $source = null,
    ): self {
        $self = new self;

        $self['code'] = $code;
        $self['title'] = $title;

        null !== $detail && $self['detail'] = $detail;
        null !== $meta && $self['meta'] = $meta;
        null !== $source && $self['source'] = $source;

        return $self;
    }

    /**
     * The Telnyx error code.
     */
    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * A short summary of the error.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * What went wrong.
     */
    public function withDetail(string $detail): self
    {
        $self = clone $this;
        $self['detail'] = $detail;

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

    /**
     * The part of the request that caused the error.
     *
     * @param Source|SourceShape $source
     */
    public function withSource(Source|array $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }
}
