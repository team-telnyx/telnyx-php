<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatus;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatusNe;
use Telnyx\Iam\APIKeys\IamAPIKey;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface APIKeysContract
{
    /**
     * @api
     *
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus Keeps the keys with these statuses. One value, or several separated by commas.
     * @param FilterStatusNe|value-of<FilterStatusNe> $filterStatusNe leaves out the keys with this status
     * @param string $filterUserID keeps the keys of this user
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamAPIKey>
     *
     * @throws APIException
     */
    public function list(
        ?array $filterStatus = null,
        FilterStatusNe|string|null $filterStatusNe = null,
        ?string $filterUserID = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse;
}
