<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams\FilterStatus;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ServiceAccountsContract
{
    /**
     * @api
     *
     * @param string $name the service account's name, unique among the organization's service accounts
     * @param string|Omitted|null $description what the service account is for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string|Omitted|null $description = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IamServiceAccountResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param string|Omitted|null $description what the service account is for
     * @param string $name the service account's name, unique among the organization's service accounts
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamServiceAccountResponse;

    /**
     * @api
     *
     * @param string $filterNameContains keeps the service accounts whose name contains this text, without regard to case
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus Keeps the service accounts with these statuses. One value, or several separated by commas.
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamServiceAccount>
     *
     * @throws APIException
     */
    public function list(
        ?string $filterNameContains = null,
        ?array $filterStatus = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse;
}
