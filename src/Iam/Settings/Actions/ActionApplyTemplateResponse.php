<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data
 * @phpstan-import-type ErrorShape from \Telnyx\Iam\Settings\Actions\Error
 *
 * @phpstan-type ActionApplyTemplateResponseShape = array{
 *   data?: null|Data|DataShape, errors?: list<Error|ErrorShape>|null
 * }
 */
final class ActionApplyTemplateResponse implements BaseModel
{
    /** @use SdkModel<ActionApplyTemplateResponseShape> */
    use SdkModel;

    #[Optional]
    public ?Data $data;

    /** @var list<Error>|null $errors */
    #[Optional(list: Error::class)]
    public ?array $errors;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Data|DataShape|null $data
     * @param list<Error|ErrorShape>|null $errors
     */
    public static function with(
        Data|array|null $data = null,
        ?array $errors = null
    ): self {
        $self = new self;

        null !== $data && $self['data'] = $data;
        null !== $errors && $self['errors'] = $errors;

        return $self;
    }

    /**
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param list<Error|ErrorShape> $errors
     */
    public function withErrors(array $errors): self
    {
        $self = clone $this;
        $self['errors'] = $errors;

        return $self;
    }
}
