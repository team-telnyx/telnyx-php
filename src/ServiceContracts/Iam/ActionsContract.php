<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Actions\ActionGetResponse;
use Telnyx\Iam\Actions\IamAction;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsContract
{
    /**
     * @api
     *
     * @param string $id an exact action ID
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
    ): DefaultFlatPagination;
}
