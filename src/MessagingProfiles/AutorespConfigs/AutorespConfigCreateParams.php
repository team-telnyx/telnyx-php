<?php

declare(strict_types=1);

namespace Telnyx\MessagingProfiles\AutorespConfigs;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigCreateParams\Op;

/**
 * Creates an auto-response rule on the specified messaging profile. Matching inbound messages trigger the configured response.
 *
 * @see Telnyx\Services\MessagingProfiles\AutorespConfigsService::create()
 *
 * @phpstan-type AutorespConfigCreateParamsShape = array{
 *   countryCode: string,
 *   keywords: list<string>,
 *   op: Op|value-of<Op>,
 *   respText?: string|null,
 * }
 */
final class AutorespConfigCreateParams implements BaseModel
{
    /** @use SdkModel<AutorespConfigCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * ISO 3166-1 alpha-2 code of the sender's country the rule applies to, or `*` for every country. A rule for the sender's country takes precedence over a `*` rule, keyword by keyword. A `*` rule must include its `op`'s default keyword, exactly as written: `STOP` for `stop`, `START` for `start`, `HELP` for `info`.
     */
    #[Required('country_code')]
    public string $countryCode;

    /**
     * Keywords that trigger this rule, 1 to 20 characters each. Matching ignores case and surrounding spaces, and a keyword can appear in only one rule per messaging profile and `country_code`. Reserved keywords can only be used with one `op`: `STOP`, `STOPALL`, `STOP ALL`, `END`, `CANCEL`, `UNSUBSCRIBE`, `QUIT`, `REVOKE`, `OPT OUT`, `OPTOUT` and `OPT-OUT` with `stop`; `START` and `UNSTOP` with `start`; `HELP` with `info`. A rule created before these limits may keep an existing keyword that breaks them when updated with the same `op`.
     *
     * @var list<string> $keywords
     */
    #[Required(list: 'string')]
    public array $keywords;

    /**
     * What a matching inbound message does: `stop` opts the sender out (creates a block rule), `start` opts them back in (removes it), and `info` only sends `resp_text`.
     *
     * @var value-of<Op> $op
     */
    #[Required(enum: Op::class)]
    public string $op;

    /**
     * Reply sent to the sender when the rule matches.
     */
    #[Optional('resp_text')]
    public ?string $respText;

    /**
     * `new AutorespConfigCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutorespConfigCreateParams::with(countryCode: ..., keywords: ..., op: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutorespConfigCreateParams)
     *   ->withCountryCode(...)
     *   ->withKeywords(...)
     *   ->withOp(...)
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
     * @param list<string> $keywords
     * @param Op|value-of<Op> $op
     */
    public static function with(
        string $countryCode,
        array $keywords,
        Op|string $op,
        ?string $respText = null
    ): self {
        $self = new self;

        $self['countryCode'] = $countryCode;
        $self['keywords'] = $keywords;
        $self['op'] = $op;

        null !== $respText && $self['respText'] = $respText;

        return $self;
    }

    /**
     * ISO 3166-1 alpha-2 code of the sender's country the rule applies to, or `*` for every country. A rule for the sender's country takes precedence over a `*` rule, keyword by keyword. A `*` rule must include its `op`'s default keyword, exactly as written: `STOP` for `stop`, `START` for `start`, `HELP` for `info`.
     */
    public function withCountryCode(string $countryCode): self
    {
        $self = clone $this;
        $self['countryCode'] = $countryCode;

        return $self;
    }

    /**
     * Keywords that trigger this rule, 1 to 20 characters each. Matching ignores case and surrounding spaces, and a keyword can appear in only one rule per messaging profile and `country_code`. Reserved keywords can only be used with one `op`: `STOP`, `STOPALL`, `STOP ALL`, `END`, `CANCEL`, `UNSUBSCRIBE`, `QUIT`, `REVOKE`, `OPT OUT`, `OPTOUT` and `OPT-OUT` with `stop`; `START` and `UNSTOP` with `start`; `HELP` with `info`. A rule created before these limits may keep an existing keyword that breaks them when updated with the same `op`.
     *
     * @param list<string> $keywords
     */
    public function withKeywords(array $keywords): self
    {
        $self = clone $this;
        $self['keywords'] = $keywords;

        return $self;
    }

    /**
     * What a matching inbound message does: `stop` opts the sender out (creates a block rule), `start` opts them back in (removes it), and `info` only sends `resp_text`.
     *
     * @param Op|value-of<Op> $op
     */
    public function withOp(Op|string $op): self
    {
        $self = clone $this;
        $self['op'] = $op;

        return $self;
    }

    /**
     * Reply sent to the sender when the rule matches.
     */
    public function withRespText(string $respText): self
    {
        $self = clone $this;
        $self['respText'] = $respText;

        return $self;
    }
}
