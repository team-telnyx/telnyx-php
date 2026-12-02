<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\SimCards;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\SimCards\Actions\ActionBulkDisableVoiceResponse;
use Telnyx\SimCards\Actions\ActionBulkEnableVoiceResponse;
use Telnyx\SimCards\Actions\ActionBulkSetPublicIPsResponse;
use Telnyx\SimCards\Actions\ActionDisableResponse;
use Telnyx\SimCards\Actions\ActionDisableVoiceResponse;
use Telnyx\SimCards\Actions\ActionEnableResponse;
use Telnyx\SimCards\Actions\ActionEnableVoiceResponse;
use Telnyx\SimCards\Actions\ActionGetResponse;
use Telnyx\SimCards\Actions\ActionListParams\Filter;
use Telnyx\SimCards\Actions\ActionRemovePublicIPResponse;
use Telnyx\SimCards\Actions\ActionSetPublicIPResponse;
use Telnyx\SimCards\Actions\ActionSetStandbyResponse;
use Telnyx\SimCards\Actions\ActionValidateRegistrationCodesResponse;
use Telnyx\SimCards\Actions\WirelessSimCardAction;

/**
 * @phpstan-import-type FilterShape from \Telnyx\SimCards\Actions\ActionListParams\Filter
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsContract
{
    /**
     * @api
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionGetResponse;

    /**
     * @api
     *
     * @param Filter|FilterShape $filter Consolidated filter parameter for SIM card actions (deepObject style). Originally: filter[sim_card_id], filter[status], filter[bulk_sim_card_action_id], filter[action_type]
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<WirelessSimCardAction>
     *
     * @throws APIException
     */
    public function list(
        Filter|array|null $filter = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bulkDisableVoice(
        string $simCardGroupID,
        RequestOptions|array|null $requestOptions = null
    ): ActionBulkDisableVoiceResponse;

    /**
     * @api
     *
     * @param string $connectionID The identifier of the Mobile Voice Connection to associate with the SIM cards. The connection must be owned by the same user and of type <code>mobile_voice</code>. If omitted, a default Mobile Voice Connection is created and assigned automatically.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bulkEnableVoice(
        string $simCardGroupID,
        ?string $connectionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionBulkEnableVoiceResponse;

    /**
     * @api
     *
     * @param list<string> $simCardIDs
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bulkSetPublicIPs(
        array $simCardIDs,
        RequestOptions|array|null $requestOptions = null
    ): ActionBulkSetPublicIPsResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionDisableResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disableVoice(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionDisableVoiceResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionEnableResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param string $connectionID The identifier of the Mobile Voice Connection to associate with this SIM card. The connection must be owned by the same user and of type <code>mobile_voice</code>. If omitted, a default Mobile Voice Connection is created and assigned automatically.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enableVoice(
        string $id,
        ?string $connectionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionEnableVoiceResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function removePublicIP(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionRemovePublicIPResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param string $regionCode The code of the region where the public IP should be assigned. A list of available regions can be found at the regions endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function setPublicIP(
        string $id,
        ?string $regionCode = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSetPublicIPResponse;

    /**
     * @api
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function setStandby(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionSetStandbyResponse;

    /**
     * @api
     *
     * @param list<string> $registrationCodes
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function validateRegistrationCodes(
        ?array $registrationCodes = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionValidateRegistrationCodesResponse;
}
