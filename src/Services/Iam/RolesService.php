<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\IamRole;
use Telnyx\Iam\Roles\IamRoleResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\RolesContract;
use Telnyx\Services\Iam\Roles\StatementsService;

/**
 * Named sets of statements that the organization gives to users and service accounts with grants.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class RolesService implements RolesContract
{
    /**
     * @api
     */
    public RolesRawService $raw;

    /**
     * @api
     */
    public StatementsService $statements;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new RolesRawService($client);
        $this->statements = new StatementsService($client);
    }

    /**
     * @api
     *
     * Creates a role with a name and an optional description. The name must be unique in the organization, without regard to case. A new role allows nothing until it has a statement. Add statements with `POST /v2/iam/roles/{role_id}/statements`, and give the role to users and service accounts with `POST /v2/iam/grants`.
     *
     * Its action is `iam_roles.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $name the role's name, unique in the organization without regard to case
     * @param string|Omitted|null $description what the role is for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string|Omitted|null $description = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IamRoleResponse {
        $params = array_filter(
            ['name' => $name, 'description' => $description],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one of the organization's roles. A role of another organization answers `404`.
     *
     * Its action is `iam_roles.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamRoleResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Changes a role's name, its description, or both. A field left out keeps its value. What a role allows is changed through its statements.
     *
     * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the role's ID
     * @param string|Omitted|null $description the role's new description
     * @param string $name the role's new name, unique in the organization without regard to case
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamRoleResponse {
        $params = array_filter(
            ['description' => $description, 'name' => $name ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the organization's roles, newest first.
     *
     * Its action is `iam_roles.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamRole>
     *
     * @throws APIException
     */
    public function list(
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a role and its statements. A role that is still granted to a user or a service account cannot be deleted and answers `409`, so revoke its grants first.
     *
     * Its action is `iam_roles.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamRoleResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
