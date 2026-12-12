<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\RecordType;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1 as Step;

/**
 * @phpstan-import-type Step1Shape from \Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1
 *
 * @phpstan-type DataShape = array{
 *   recordType: RecordType|value-of<RecordType>,
 *   steps: list<Step|Step1Shape>,
 *   success: bool,
 *   template: string,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /** @var value-of<RecordType> $recordType */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /** @var list<Step> $steps */
    #[Required(list: Step::class)]
    public array $steps;

    #[Required]
    public bool $success;

    #[Required]
    public string $template;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(recordType: ..., steps: ..., success: ..., template: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withRecordType(...)
     *   ->withSteps(...)
     *   ->withSuccess(...)
     *   ->withTemplate(...)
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
     * @param RecordType|value-of<RecordType> $recordType
     * @param list<Step|Step1Shape> $steps
     */
    public static function with(
        RecordType|string $recordType,
        array $steps,
        bool $success,
        string $template
    ): self {
        $self = new self;

        $self['recordType'] = $recordType;
        $self['steps'] = $steps;
        $self['success'] = $success;
        $self['template'] = $template;

        return $self;
    }

    /**
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * @param list<Step|Step1Shape> $steps
     */
    public function withSteps(array $steps): self
    {
        $self = clone $this;
        $self['steps'] = $steps;

        return $self;
    }

    public function withSuccess(bool $success): self
    {
        $self = clone $this;
        $self['success'] = $success;

        return $self;
    }

    public function withTemplate(string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
