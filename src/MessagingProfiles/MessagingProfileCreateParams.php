<?php

declare(strict_types=1);

namespace Telnyx\MessagingProfiles;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\MessagingProfiles\MessagingProfileCreateParams\WebhookAPIVersion;

/**
 * Creates a messaging profile that controls outbound sender selection, webhook delivery, and inbound message handling for associated numbers and short codes.
 *
 * @see Telnyx\Services\MessagingProfilesService::create()
 *
 * @phpstan-import-type MessagingProfileFeaturesShape from \Telnyx\MessagingProfiles\MessagingProfileFeatures
 * @phpstan-import-type Mm7MetadataShape from \Telnyx\MessagingProfiles\Mm7Metadata
 * @phpstan-import-type NumberPoolSettingsShape from \Telnyx\MessagingProfiles\NumberPoolSettings
 * @phpstan-import-type URLShortenerSettingsShape from \Telnyx\MessagingProfiles\URLShortenerSettings
 *
 * @phpstan-type MessagingProfileCreateParamsShape = array{
 *   name: string,
 *   whitelistedDestinations: list<string>,
 *   aiAssistantID?: string|null,
 *   alphaSender?: string|null,
 *   dailySpendLimit?: string|null,
 *   dailySpendLimitEnabled?: bool|null,
 *   enabled?: bool|null,
 *   features?: null|MessagingProfileFeatures|MessagingProfileFeaturesShape,
 *   healthWebhookURL?: string|null,
 *   mm7Metadata?: null|Mm7Metadata|Mm7MetadataShape,
 *   mmsFallBackToSMS?: bool|null,
 *   mmsTranscoding?: bool|null,
 *   mobileOnly?: bool|null,
 *   numberPoolSettings?: null|NumberPoolSettings|NumberPoolSettingsShape,
 *   redactionEnabled?: bool|null,
 *   redactionLevel?: int|null,
 *   resourceGroupID?: string|null,
 *   smartEncoding?: bool|null,
 *   urlShortenerSettings?: null|URLShortenerSettings|URLShortenerSettingsShape,
 *   webhookAPIVersion?: null|WebhookAPIVersion|value-of<WebhookAPIVersion>,
 *   webhookFailoverURL?: string|null,
 *   webhookURL?: string|null,
 * }
 */
final class MessagingProfileCreateParams implements BaseModel
{
    /** @use SdkModel<MessagingProfileCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A user friendly name for the messaging profile.
     */
    #[Required]
    public string $name;

    /**
     * Destinations to which the messaging profile is allowed to send. The elements in the list must be valid ISO 3166-1 alpha-2 country codes. If set to `["*"]` all destinations will be allowed.
     *
     * @var list<string> $whitelistedDestinations
     */
    #[Required('whitelisted_destinations', list: 'string')]
    public array $whitelistedDestinations;

    /**
     * The AI assistant ID to associate with this messaging profile.
     */
    #[Optional('ai_assistant_id', nullable: true)]
    public ?string $aiAssistantID;

    /**
     * The alphanumeric sender ID to use when sending to destinations that require an alphanumeric sender ID.
     */
    #[Optional('alpha_sender', nullable: true)]
    public ?string $alphaSender;

    /**
     * The maximum amount of money (in USD) that can be spent by this profile before midnight UTC.
     */
    #[Optional('daily_spend_limit')]
    public ?string $dailySpendLimit;

    /**
     * Whether to enforce the value configured by `daily_spend_limit`.
     */
    #[Optional('daily_spend_limit_enabled')]
    public ?bool $dailySpendLimitEnabled;

    /**
     * Specifies whether the messaging profile is enabled or not.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * Telnyx product features the messaging customer can enable on the messaging profile. Keys map to individual feature flags; unknown keys are accepted and preserved for forward compatibility with rolling deployments.
     */
    #[Optional(nullable: true)]
    public ?MessagingProfileFeatures $features;

    /**
     * A URL to receive health check webhooks for numbers in this profile.
     */
    #[Optional('health_webhook_url', nullable: true)]
    public ?string $healthWebhookURL;

    /**
     * MM7 settings for inbound messages.
     */
    #[Optional('mm7_metadata', nullable: true)]
    public ?Mm7Metadata $mm7Metadata;

    /**
     * enables SMS fallback for MMS messages.
     */
    #[Optional('mms_fall_back_to_sms')]
    public ?bool $mmsFallBackToSMS;

    /**
     * enables automated resizing of MMS media.
     */
    #[Optional('mms_transcoding')]
    public ?bool $mmsTranscoding;

    /**
     * Send messages only to mobile phone numbers.
     */
    #[Optional('mobile_only')]
    public ?bool $mobileOnly;

    /**
     * Number Pool allows you to send messages from a pool of numbers of different types, assigning
     * weights to each type. The pool consists of all the long code and toll free numbers
     * assigned to the messaging profile.
     *
     * To disable this feature, set the object field to `null`.
     */
    #[Optional('number_pool_settings', nullable: true)]
    public ?NumberPoolSettings $numberPoolSettings;

    /**
     * Enables message content redaction for allowlisted organizations. Contact support to enable access. For organizations not on the allowlist, creation uses redaction_enabled=false and redaction_level=2.
     */
    #[Optional('redaction_enabled')]
    public ?bool $redactionEnabled;

    /**
     * Applies when redaction_enabled is true. Level 1 redacts message records and reporting, but not inbound webhook payloads. Level 2 (default) also redacts message body, media, and source phone number in inbound webhook payloads. Available only to allowlisted organizations. For organizations not on the allowlist, creation uses redaction_enabled=false and redaction_level=2.
     */
    #[Optional('redaction_level')]
    public ?int $redactionLevel;

    /**
     * The resource group ID to associate with this messaging profile.
     */
    #[Optional('resource_group_id', nullable: true)]
    public ?string $resourceGroupID;

    /**
     * Enables automatic character encoding optimization for SMS messages. When enabled, the system automatically selects the most efficient encoding (GSM-7 or UCS-2) based on message content to maximize character limits and minimize costs.
     */
    #[Optional('smart_encoding')]
    public ?bool $smartEncoding;

    /**
     * The URL shortener feature allows automatic replacement of URLs that were generated using
     * a public URL shortener service. Some examples include bit.do, bit.ly, goo.gl, ht.ly,
     * is.gd, ow.ly, rebrand.ly, t.co, tiny.cc, and tinyurl.com. Such URLs are replaced with
     * with links generated by Telnyx. The use of custom links can improve branding and message
     * deliverability.
     *
     * To disable this feature, set the object field to `null`.
     */
    #[Optional('url_shortener_settings', nullable: true)]
    public ?URLShortenerSettings $urlShortenerSettings;

    /**
     * Determines which webhook format will be used, Telnyx API v1, v2, or a legacy 2010-04-01 format.
     *
     * @var value-of<WebhookAPIVersion>|null $webhookAPIVersion
     */
    #[Optional('webhook_api_version', enum: WebhookAPIVersion::class)]
    public ?string $webhookAPIVersion;

    /**
     * The failover URL where webhooks related to this messaging profile will be sent if sending to the primary URL fails.
     */
    #[Optional('webhook_failover_url', nullable: true)]
    public ?string $webhookFailoverURL;

    /**
     * The URL where webhooks related to this messaging profile will be sent.
     */
    #[Optional('webhook_url', nullable: true)]
    public ?string $webhookURL;

    /**
     * `new MessagingProfileCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessagingProfileCreateParams::with(name: ..., whitelistedDestinations: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessagingProfileCreateParams)
     *   ->withName(...)
     *   ->withWhitelistedDestinations(...)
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
     * @param list<string> $whitelistedDestinations
     * @param Omitted|MessagingProfileFeatures|MessagingProfileFeaturesShape|null $features
     * @param Omitted|Mm7Metadata|Mm7MetadataShape|null $mm7Metadata
     * @param Omitted|NumberPoolSettings|NumberPoolSettingsShape|null $numberPoolSettings
     * @param Omitted|URLShortenerSettings|URLShortenerSettingsShape|null $urlShortenerSettings
     * @param WebhookAPIVersion|value-of<WebhookAPIVersion>|null $webhookAPIVersion
     */
    public static function with(
        string $name,
        array $whitelistedDestinations,
        string|Omitted|null $aiAssistantID = Omitted::VALUE,
        string|Omitted|null $alphaSender = Omitted::VALUE,
        Omitted|MessagingProfileFeatures|array|null $features = Omitted::VALUE,
        string|Omitted|null $healthWebhookURL = Omitted::VALUE,
        Omitted|Mm7Metadata|array|null $mm7Metadata = Omitted::VALUE,
        Omitted|NumberPoolSettings|array|null $numberPoolSettings = Omitted::VALUE,
        string|Omitted|null $resourceGroupID = Omitted::VALUE,
        Omitted|URLShortenerSettings|array|null $urlShortenerSettings = Omitted::VALUE,
        string|Omitted|null $webhookFailoverURL = Omitted::VALUE,
        string|Omitted|null $webhookURL = Omitted::VALUE,
        ?string $dailySpendLimit = null,
        ?bool $dailySpendLimitEnabled = null,
        ?bool $enabled = null,
        ?bool $mmsFallBackToSMS = null,
        ?bool $mmsTranscoding = null,
        ?bool $mobileOnly = null,
        ?bool $redactionEnabled = null,
        ?int $redactionLevel = null,
        ?bool $smartEncoding = null,
        WebhookAPIVersion|string|null $webhookAPIVersion = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['whitelistedDestinations'] = $whitelistedDestinations;

        Omitted::VALUE !== $aiAssistantID && $self['aiAssistantID'] = $aiAssistantID;
        Omitted::VALUE !== $alphaSender && $self['alphaSender'] = $alphaSender;
        null !== $dailySpendLimit && $self['dailySpendLimit'] = $dailySpendLimit;
        null !== $dailySpendLimitEnabled && $self['dailySpendLimitEnabled'] = $dailySpendLimitEnabled;
        null !== $enabled && $self['enabled'] = $enabled;
        Omitted::VALUE !== $features && $self['features'] = $features;
        Omitted::VALUE !== $healthWebhookURL && $self['healthWebhookURL'] = $healthWebhookURL;
        Omitted::VALUE !== $mm7Metadata && $self['mm7Metadata'] = $mm7Metadata;
        null !== $mmsFallBackToSMS && $self['mmsFallBackToSMS'] = $mmsFallBackToSMS;
        null !== $mmsTranscoding && $self['mmsTranscoding'] = $mmsTranscoding;
        null !== $mobileOnly && $self['mobileOnly'] = $mobileOnly;
        Omitted::VALUE !== $numberPoolSettings && $self['numberPoolSettings'] = $numberPoolSettings;
        null !== $redactionEnabled && $self['redactionEnabled'] = $redactionEnabled;
        null !== $redactionLevel && $self['redactionLevel'] = $redactionLevel;
        Omitted::VALUE !== $resourceGroupID && $self['resourceGroupID'] = $resourceGroupID;
        null !== $smartEncoding && $self['smartEncoding'] = $smartEncoding;
        Omitted::VALUE !== $urlShortenerSettings && $self['urlShortenerSettings'] = $urlShortenerSettings;
        null !== $webhookAPIVersion && $self['webhookAPIVersion'] = $webhookAPIVersion;
        Omitted::VALUE !== $webhookFailoverURL && $self['webhookFailoverURL'] = $webhookFailoverURL;
        Omitted::VALUE !== $webhookURL && $self['webhookURL'] = $webhookURL;

        return $self;
    }

    /**
     * A user friendly name for the messaging profile.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Destinations to which the messaging profile is allowed to send. The elements in the list must be valid ISO 3166-1 alpha-2 country codes. If set to `["*"]` all destinations will be allowed.
     *
     * @param list<string> $whitelistedDestinations
     */
    public function withWhitelistedDestinations(
        array $whitelistedDestinations
    ): self {
        $self = clone $this;
        $self['whitelistedDestinations'] = $whitelistedDestinations;

        return $self;
    }

    /**
     * The AI assistant ID to associate with this messaging profile.
     */
    public function withAIAssistantID(?string $aiAssistantID): self
    {
        $self = clone $this;
        $self['aiAssistantID'] = $aiAssistantID;

        return $self;
    }

    /**
     * The alphanumeric sender ID to use when sending to destinations that require an alphanumeric sender ID.
     */
    public function withAlphaSender(?string $alphaSender): self
    {
        $self = clone $this;
        $self['alphaSender'] = $alphaSender;

        return $self;
    }

    /**
     * The maximum amount of money (in USD) that can be spent by this profile before midnight UTC.
     */
    public function withDailySpendLimit(string $dailySpendLimit): self
    {
        $self = clone $this;
        $self['dailySpendLimit'] = $dailySpendLimit;

        return $self;
    }

    /**
     * Whether to enforce the value configured by `daily_spend_limit`.
     */
    public function withDailySpendLimitEnabled(
        bool $dailySpendLimitEnabled
    ): self {
        $self = clone $this;
        $self['dailySpendLimitEnabled'] = $dailySpendLimitEnabled;

        return $self;
    }

    /**
     * Specifies whether the messaging profile is enabled or not.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * Telnyx product features the messaging customer can enable on the messaging profile. Keys map to individual feature flags; unknown keys are accepted and preserved for forward compatibility with rolling deployments.
     *
     * @param MessagingProfileFeatures|MessagingProfileFeaturesShape|null $features
     */
    public function withFeatures(
        MessagingProfileFeatures|array|null $features
    ): self {
        $self = clone $this;
        $self['features'] = $features;

        return $self;
    }

    /**
     * A URL to receive health check webhooks for numbers in this profile.
     */
    public function withHealthWebhookURL(?string $healthWebhookURL): self
    {
        $self = clone $this;
        $self['healthWebhookURL'] = $healthWebhookURL;

        return $self;
    }

    /**
     * MM7 settings for inbound messages.
     *
     * @param Mm7Metadata|Mm7MetadataShape|null $mm7Metadata
     */
    public function withMm7Metadata(Mm7Metadata|array|null $mm7Metadata): self
    {
        $self = clone $this;
        $self['mm7Metadata'] = $mm7Metadata;

        return $self;
    }

    /**
     * enables SMS fallback for MMS messages.
     */
    public function withMmsFallBackToSMS(bool $mmsFallBackToSMS): self
    {
        $self = clone $this;
        $self['mmsFallBackToSMS'] = $mmsFallBackToSMS;

        return $self;
    }

    /**
     * enables automated resizing of MMS media.
     */
    public function withMmsTranscoding(bool $mmsTranscoding): self
    {
        $self = clone $this;
        $self['mmsTranscoding'] = $mmsTranscoding;

        return $self;
    }

    /**
     * Send messages only to mobile phone numbers.
     */
    public function withMobileOnly(bool $mobileOnly): self
    {
        $self = clone $this;
        $self['mobileOnly'] = $mobileOnly;

        return $self;
    }

    /**
     * Number Pool allows you to send messages from a pool of numbers of different types, assigning
     * weights to each type. The pool consists of all the long code and toll free numbers
     * assigned to the messaging profile.
     *
     * To disable this feature, set the object field to `null`.
     *
     * @param NumberPoolSettings|NumberPoolSettingsShape|null $numberPoolSettings
     */
    public function withNumberPoolSettings(
        NumberPoolSettings|array|null $numberPoolSettings
    ): self {
        $self = clone $this;
        $self['numberPoolSettings'] = $numberPoolSettings;

        return $self;
    }

    /**
     * Enables message content redaction for allowlisted organizations. Contact support to enable access. For organizations not on the allowlist, creation uses redaction_enabled=false and redaction_level=2.
     */
    public function withRedactionEnabled(bool $redactionEnabled): self
    {
        $self = clone $this;
        $self['redactionEnabled'] = $redactionEnabled;

        return $self;
    }

    /**
     * Applies when redaction_enabled is true. Level 1 redacts message records and reporting, but not inbound webhook payloads. Level 2 (default) also redacts message body, media, and source phone number in inbound webhook payloads. Available only to allowlisted organizations. For organizations not on the allowlist, creation uses redaction_enabled=false and redaction_level=2.
     */
    public function withRedactionLevel(int $redactionLevel): self
    {
        $self = clone $this;
        $self['redactionLevel'] = $redactionLevel;

        return $self;
    }

    /**
     * The resource group ID to associate with this messaging profile.
     */
    public function withResourceGroupID(?string $resourceGroupID): self
    {
        $self = clone $this;
        $self['resourceGroupID'] = $resourceGroupID;

        return $self;
    }

    /**
     * Enables automatic character encoding optimization for SMS messages. When enabled, the system automatically selects the most efficient encoding (GSM-7 or UCS-2) based on message content to maximize character limits and minimize costs.
     */
    public function withSmartEncoding(bool $smartEncoding): self
    {
        $self = clone $this;
        $self['smartEncoding'] = $smartEncoding;

        return $self;
    }

    /**
     * The URL shortener feature allows automatic replacement of URLs that were generated using
     * a public URL shortener service. Some examples include bit.do, bit.ly, goo.gl, ht.ly,
     * is.gd, ow.ly, rebrand.ly, t.co, tiny.cc, and tinyurl.com. Such URLs are replaced with
     * with links generated by Telnyx. The use of custom links can improve branding and message
     * deliverability.
     *
     * To disable this feature, set the object field to `null`.
     *
     * @param URLShortenerSettings|URLShortenerSettingsShape|null $urlShortenerSettings
     */
    public function withURLShortenerSettings(
        URLShortenerSettings|array|null $urlShortenerSettings
    ): self {
        $self = clone $this;
        $self['urlShortenerSettings'] = $urlShortenerSettings;

        return $self;
    }

    /**
     * Determines which webhook format will be used, Telnyx API v1, v2, or a legacy 2010-04-01 format.
     *
     * @param WebhookAPIVersion|value-of<WebhookAPIVersion> $webhookAPIVersion
     */
    public function withWebhookAPIVersion(
        WebhookAPIVersion|string $webhookAPIVersion
    ): self {
        $self = clone $this;
        $self['webhookAPIVersion'] = $webhookAPIVersion;

        return $self;
    }

    /**
     * The failover URL where webhooks related to this messaging profile will be sent if sending to the primary URL fails.
     */
    public function withWebhookFailoverURL(?string $webhookFailoverURL): self
    {
        $self = clone $this;
        $self['webhookFailoverURL'] = $webhookFailoverURL;

        return $self;
    }

    /**
     * The URL where webhooks related to this messaging profile will be sent.
     */
    public function withWebhookURL(?string $webhookURL): self
    {
        $self = clone $this;
        $self['webhookURL'] = $webhookURL;

        return $self;
    }
}
