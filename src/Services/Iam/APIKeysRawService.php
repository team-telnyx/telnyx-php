<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\APIKeyListParams;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatus;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatusNe;
use Telnyx\Iam\APIKeys\IamAPIKey;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeysRawContract;

/**
 * The API keys of every user of the organization, the owner's included.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class APIKeysRawService implements APIKeysRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Lists the API keys of every user of the organization, the owner's included, newest first, with each key's user, status, and when it was last used. Deleted keys and the keys of blocked users are not listed. API keys are created in Mission Control Portal or at `POST /v2/api_keys`, and a key's value is never returned here.
     *
     * Its action is `organization_api_keys.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>,
     *   filterStatusNe?: FilterStatusNe|value-of<FilterStatusNe>,
     *   filterUserID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|APIKeyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamAPIKey>>
     *
     * @throws APIException
     */
    public function list(
        array|APIKeyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = APIKeyListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/api_keys',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterStatus' => 'filter[status]',
                    'filterStatusNe' => 'filter[status][ne]',
                    'filterUserID' => 'filter[user_id]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: IamAPIKey::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes an API key of any user of the organization, which revokes it for good. The response shows the key as it was just before the deletion.
     *
     * Its action is `organization_api_keys.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamAPIKeyResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/api_keys/%1$s', $id],
            options: $requestOptions,
            convert: IamAPIKeyResponse::class,
        );
    }
}
