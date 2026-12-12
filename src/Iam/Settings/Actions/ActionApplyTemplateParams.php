<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Settings\Actions\ActionApplyTemplateParams\Template;

/**
 * Organization owner only. Seeds an empty guardrail, denies v2_api_key authentication on regular IAM requests, denies API-key creation, and sets the SAT lifetime cap to exactly 90 days. Preserves IAM enablement and API-key rules. Existing tokens and IAM-exempt routes are unchanged. Steps persist independently; on failure earlier successes remain and later steps are skipped. Repeating the request reuses existing statements.
 *
 * @see Telnyx\Services\Iam\Settings\ActionsService::applyTemplate()
 *
 * @phpstan-type ActionApplyTemplateParamsShape = array{
 *   template: Template|value-of<Template>
 * }
 */
final class ActionApplyTemplateParams implements BaseModel
{
    /** @use SdkModel<ActionApplyTemplateParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var value-of<Template> $template */
    #[Required(enum: Template::class)]
    public string $template;

    /**
     * `new ActionApplyTemplateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionApplyTemplateParams::with(template: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionApplyTemplateParams)->withTemplate(...)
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
     * @param Template|value-of<Template> $template
     */
    public static function with(Template|string $template): self
    {
        $self = new self;

        $self['template'] = $template;

        return $self;
    }

    /**
     * @param Template|value-of<Template> $template
     */
    public function withTemplate(Template|string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
