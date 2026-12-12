<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Actions\ActionGetResponse;
use Telnyx\Iam\Actions\IamAction;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ActionsContract;

/**
 * The catalog of actions that routes declare and statements allow or deny.
 *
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
     * Returns one action of the catalog and the operations it covers.
     *
     * Its action is `actions.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id an exact action ID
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
     * Lists the actions that routes declare and statements allow or deny, with the operations each action covers. The catalog is the same for every organization. Search it by action ID, description, or path, or filter it by product or by the path of an operation.
     *
     * Its action is `actions.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $filterPath keeps the actions with an operation at exactly this path
     * @param string $filterPathContains keeps the actions with an operation whose path contains this text
     * @param string $filterProductID keeps the actions of one product
     * @param string $filterSearch matches the action ID, its description, or the path of an operation it covers
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamAction>
     *
     * @throws APIException
     */
    public function list(
        ?string $filterPath = null,
        ?string $filterPathContains = null,
        ?string $filterProductID = null,
        ?string $filterSearch = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterPath' => $filterPath ?? Omitted::VALUE,
                'filterPathContains' => $filterPathContains ?? Omitted::VALUE,
                'filterProductID' => $filterProductID ?? Omitted::VALUE,
                'filterSearch' => $filterSearch ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
