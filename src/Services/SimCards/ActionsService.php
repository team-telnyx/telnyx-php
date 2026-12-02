<?php

declare(strict_types=1);

namespace Telnyx\Services\SimCards;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\SimCards\ActionsContract;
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
final class ActionsService implements ActionsContract
{
    /**
     * @api
     */
    public ActionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ActionsRawService($client);
    }

    /**
     * @api
     *
     * This API fetches detailed information about a SIM card action to follow-up on an existing asynchronous operation.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API lists a paginated collection of SIM card actions. It enables exploring a collection of existing asynchronous operations using specific filters.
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
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filter' => $filter ?? Omitted::VALUE,
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API triggers an asynchronous operation to disable voice on SIM cards belonging to a specified SIM Card Group.<br/>
     * For each SIM Card a SIM Card Action will be generated. The status of the SIM Card Actions can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * The overall status of the Bulk SIM Card Action can be followed through the [List Bulk SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-bulk-sim-card-actions) API.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bulkDisableVoice(
        string $simCardGroupID,
        RequestOptions|array|null $requestOptions = null
    ): ActionBulkDisableVoiceResponse {
        $params = ['simCardGroupID' => $simCardGroupID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->bulkDisableVoice(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API triggers an asynchronous operation to enable voice on SIM cards belonging to a specified SIM Card Group.<br/>
     * For each SIM Card a SIM Card Action will be generated. The status of the SIM Card Actions can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * The overall status of the Bulk SIM Card Action can be followed through the [List Bulk SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-bulk-sim-card-actions) API.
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
    ): ActionBulkEnableVoiceResponse {
        $params = array_filter(
            [
                'simCardGroupID' => $simCardGroupID,
                'connectionID' => $connectionID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->bulkEnableVoice(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API triggers an asynchronous operation to set a public IP for each of the specified SIM cards.<br/>
     * For each SIM Card a SIM Card Action will be generated. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param list<string> $simCardIDs
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bulkSetPublicIPs(
        array $simCardIDs,
        RequestOptions|array|null $requestOptions = null
    ): ActionBulkSetPublicIPsResponse {
        $params = ['simCardIDs' => $simCardIDs];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->bulkSetPublicIPs(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API disables a SIM card, disconnecting it from the network and making it impossible to consume data.<br/>
     * The API will trigger an asynchronous operation called a SIM Card Action. Transitioning to the disabled state may take a period of time. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionDisableResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->disable($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API disables voice calling on a SIM card. The SIM card will no longer be able to make or receive calls.<br/>
     * The API will trigger an asynchronous operation called a SIM Card Action. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disableVoice(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionDisableVoiceResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->disableVoice($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API enables a SIM card, connecting it to the network and making it possible to consume data.<br/>
     * To enable a SIM card, it must be associated with a SIM card group.<br/>
     * The API will trigger an asynchronous operation called a SIM Card Action. Transitioning to the enabled state may take a period of time. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionEnableResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enable($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API enables voice calling on a SIM card. When a <code>connection_id</code> is provided, the SIM is associated with the specified Mobile Voice Connection. The connection must be owned by the same user and of type <code>mobile_voice</code>.<br/>
     * The API will trigger an asynchronous operation called a SIM Card Action. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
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
    ): ActionEnableVoiceResponse {
        $params = array_filter(
            ['connectionID' => $connectionID ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enableVoice($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API removes an existing public IP from a SIM card. <br/><br/>
     *  The API will trigger an asynchronous operation called a SIM Card Action. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function removePublicIP(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionRemovePublicIPResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->removePublicIP($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * This API makes a SIM card reachable on the public internet by mapping a random public IP to the SIM card. <br/><br/>
     *  The API will trigger an asynchronous operation called a SIM Card Action. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API. <br/><br/>
     *  Setting a Public IP to a SIM Card incurs a charge and will only succeed if the account has sufficient funds.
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
    ): ActionSetPublicIPResponse {
        $params = array_filter(
            ['regionCode' => $regionCode ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->setPublicIP($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * The SIM card will be able to connect to the network once the process to set it to standby has been completed, thus making it possible to consume data.<br/>
     * To set a SIM card to standby, it must be associated with SIM card group.<br/>
     * The API will trigger an asynchronous operation called a SIM Card Action. Transitioning to the standby state may take a period of time. The status of the SIM Card Action can be followed through the [List SIM Card Action](https://developers.telnyx.com/api-reference/sim-card-actions/list-sim-card-actions) API.
     *
     * @param string $id identifies the SIM
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function setStandby(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): ActionSetStandbyResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->setStandby($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * It validates whether SIM card registration codes are valid or not.
     *
     * @param list<string> $registrationCodes
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function validateRegistrationCodes(
        ?array $registrationCodes = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionValidateRegistrationCodesResponse {
        $params = array_filter(
            ['registrationCodes' => $registrationCodes ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->validateRegistrationCodes(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
