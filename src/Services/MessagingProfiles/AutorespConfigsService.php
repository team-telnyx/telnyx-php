<?php

declare(strict_types=1);

namespace Telnyx\Services\MessagingProfiles;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigCreateParams\Op;
use Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigListParams\CreatedAt;
use Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigListParams\UpdatedAt;
use Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigListResponse;
use Telnyx\MessagingProfiles\AutorespConfigs\AutoRespConfigResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\MessagingProfiles\AutorespConfigsContract;

/**
 * Opt-Out Management.
 *
 * @phpstan-import-type CreatedAtShape from \Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigListParams\CreatedAt
 * @phpstan-import-type UpdatedAtShape from \Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigListParams\UpdatedAt
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AutorespConfigsService implements AutorespConfigsContract
{
    /**
     * @api
     */
    public AutorespConfigsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AutorespConfigsRawService($client);
    }

    /**
     * @api
     *
     * Creates an auto-response rule on the specified messaging profile. Matching inbound messages trigger the configured response.
     *
     * @param string $profileID unique identifier of the profile
     * @param string $countryCode ISO 3166-1 alpha-2 code of the sender's country the rule applies to, or `*` for every country. A rule for the sender's country takes precedence over a `*` rule, keyword by keyword. A `*` rule must include its `op`'s default keyword, exactly as written: `STOP` for `stop`, `START` for `start`, `HELP` for `info`.
     * @param list<string> $keywords Keywords that trigger this rule, 1 to 20 characters each. Matching ignores case and surrounding spaces, and a keyword can appear in only one rule per messaging profile and `country_code`. Reserved keywords can only be used with one `op`: `STOP`, `STOPALL`, `STOP ALL`, `END`, `CANCEL`, `UNSUBSCRIBE`, `QUIT`, `REVOKE`, `OPT OUT`, `OPTOUT` and `OPT-OUT` with `stop`; `START` and `UNSTOP` with `start`; `HELP` with `info`. A rule created before these limits may keep an existing keyword that breaks them when updated with the same `op`.
     * @param Op|value-of<Op> $op what a matching inbound message does: `stop` opts the sender out (creates a block rule), `start` opts them back in (removes it), and `info` only sends `resp_text`
     * @param string $respText reply sent to the sender when the rule matches
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $profileID,
        string $countryCode,
        array $keywords,
        Op|string $op,
        ?string $respText = null,
        RequestOptions|array|null $requestOptions = null,
    ): AutoRespConfigResponse {
        $params = array_filter(
            [
                'countryCode' => $countryCode,
                'keywords' => $keywords,
                'op' => $op,
                'respText' => $respText ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($profileID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the matching criteria and response content for the specified auto-response rule.
     *
     * @param string $autorespCfgID unique identifier of the autoresp cfg
     * @param string $profileID unique identifier of the profile
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $autorespCfgID,
        string $profileID,
        RequestOptions|array|null $requestOptions = null,
    ): AutoRespConfigResponse {
        $params = ['profileID' => $profileID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($autorespCfgID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces the configuration of the specified auto-response rule.
     *
     * @param string $autorespCfgID path param: Unique identifier of the autoresp cfg
     * @param string $profileID path param: Unique identifier of the profile
     * @param string $countryCode Body param: ISO 3166-1 alpha-2 code of the sender's country the rule applies to, or `*` for every country. A rule for the sender's country takes precedence over a `*` rule, keyword by keyword. A `*` rule must include its `op`'s default keyword, exactly as written: `STOP` for `stop`, `START` for `start`, `HELP` for `info`.
     * @param list<string> $keywords Body param: Keywords that trigger this rule, 1 to 20 characters each. Matching ignores case and surrounding spaces, and a keyword can appear in only one rule per messaging profile and `country_code`. Reserved keywords can only be used with one `op`: `STOP`, `STOPALL`, `STOP ALL`, `END`, `CANCEL`, `UNSUBSCRIBE`, `QUIT`, `REVOKE`, `OPT OUT`, `OPTOUT` and `OPT-OUT` with `stop`; `START` and `UNSTOP` with `start`; `HELP` with `info`. A rule created before these limits may keep an existing keyword that breaks them when updated with the same `op`.
     * @param \Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigUpdateParams\Op|value-of<\Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigUpdateParams\Op> $op body param: What a matching inbound message does: `stop` opts the sender out (creates a block rule), `start` opts them back in (removes it), and `info` only sends `resp_text`
     * @param string $respText body param: Reply sent to the sender when the rule matches
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $autorespCfgID,
        string $profileID,
        string $countryCode,
        array $keywords,
        \Telnyx\MessagingProfiles\AutorespConfigs\AutorespConfigUpdateParams\Op|string $op,
        ?string $respText = null,
        RequestOptions|array|null $requestOptions = null,
    ): AutoRespConfigResponse {
        $params = array_filter(
            [
                'profileID' => $profileID,
                'countryCode' => $countryCode,
                'keywords' => $keywords,
                'op' => $op,
                'respText' => $respText ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($autorespCfgID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the auto-response rules configured for the specified messaging profile.
     *
     * @param string $profileID unique identifier of the profile
     * @param string $countryCode filter results by country code
     * @param CreatedAt|CreatedAtShape $createdAt Consolidated created_at parameter (deepObject style). Originally: created_at[gte], created_at[lte]
     * @param UpdatedAt|UpdatedAtShape $updatedAt Consolidated updated_at parameter (deepObject style). Originally: updated_at[gte], updated_at[lte]
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $profileID,
        ?string $countryCode = null,
        CreatedAt|array|null $createdAt = null,
        UpdatedAt|array|null $updatedAt = null,
        RequestOptions|array|null $requestOptions = null,
    ): AutorespConfigListResponse {
        $params = array_filter(
            [
                'countryCode' => $countryCode ?? Omitted::VALUE,
                'createdAt' => $createdAt ?? Omitted::VALUE,
                'updatedAt' => $updatedAt ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($profileID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes the specified auto-response rule from the messaging profile.
     *
     * @param string $autorespCfgID unique identifier of the autoresp cfg
     * @param string $profileID unique identifier of the profile
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $autorespCfgID,
        string $profileID,
        RequestOptions|array|null $requestOptions = null,
    ): string {
        $params = ['profileID' => $profileID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($autorespCfgID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
