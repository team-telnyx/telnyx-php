<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Actions\ActionGetResponse;
use Telnyx\Iam\Actions\ActionListParams;
use Telnyx\Iam\Actions\IamAction;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ActionsRawContract;

/**
 * The catalog of actions that routes declare and statements allow or deny.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsRawService implements ActionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns one action of the catalog and the operations it covers.
     *
     * Its action is `actions.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id an exact action ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/actions/%1$s', $id],
            options: $requestOptions,
            convert: ActionGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the actions that routes declare and statements allow or deny, with the operations each action covers. The catalog is the same for every organization. Search it by action ID, description, or path, or filter it by product or by the path of an operation.
     *
     * Its action is `actions.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   filterPath?: string,
     *   filterPathContains?: string,
     *   filterProductID?: string,
     *   filterSearch?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|ActionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamAction>>
     *
     * @throws APIException
     */
    public function list(
        array|ActionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/actions',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterPath' => 'filter[path]',
                    'filterPathContains' => 'filter[path][contains]',
                    'filterProductID' => 'filter[product_id]',
                    'filterSearch' => 'filter[search]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: IamAction::class,
            page: DefaultFlatPagination::class,
        );
    }
}
