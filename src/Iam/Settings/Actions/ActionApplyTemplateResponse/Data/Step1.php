<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1\Status;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1\Step;
use Telnyx\Iam\Settings\Actions\Error;

/**
 * @phpstan-import-type ErrorShape from \Telnyx\Iam\Settings\Actions\Error
 *
 * @phpstan-type Step1Shape = array{
 *   status: Status|value-of<Status>,
 *   step: Step|value-of<Step>,
 *   id?: string|null,
 *   errors?: list<Error|ErrorShape>|null,
 * }
 */
final class Step1 implements BaseModel
{
    /** @use SdkModel<Step1Shape> */
    use SdkModel;

    /** @var value-of<Status> $status */
    #[Required(enum: Status::class)]
    public string $status;

    /** @var value-of<Step> $step */
    #[Required(enum: Step::class)]
    public string $step;

    #[Optional(nullable: true)]
    public ?string $id;

    /** @var list<Error>|null $errors */
    #[Optional(list: Error::class)]
    public ?array $errors;

    /**
     * `new Step1()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Step1::with(status: ..., step: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Step1)->withStatus(...)->withStep(...)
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
     * @param Status|value-of<Status> $status
     * @param Step|value-of<Step> $step
     * @param list<Error|ErrorShape>|null $errors
     */
    public static function with(
        Status|string $status,
        Step|string $step,
        string|Omitted|null $id = Omitted::VALUE,
        ?array $errors = null,
    ): self {
        $self = new self;

        $self['status'] = $status;
        $self['step'] = $step;

        Omitted::VALUE !== $id && $self['id'] = $id;
        null !== $errors && $self['errors'] = $errors;

        return $self;
    }

    /**
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * @param Step|value-of<Step> $step
     */
    public function withStep(Step|string $step): self
    {
        $self = clone $this;
        $self['step'] = $step;

        return $self;
    }

    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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
