<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCompactParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCompactResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCreateParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoDeleteParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoForkParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoForkResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGet3Response;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetLogResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetRefsResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetTokensResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoImportParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoImportResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoNewResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveBlobParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveFileParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveGet3Params;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveGetParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveLogParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveRawParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveRefsParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveTokensParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ReposRawContract
{
    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repositories
     * @param array<string,mixed>|RepoCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        array|RepoCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param array<string,mixed>|RepoRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $name,
        array|RepoRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name path param: The name of the repository
     * @param array<string,mixed>|RepoUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoUpdateResponse>
     *
     * @throws APIException
     */
    public function update(
        string $name,
        array|RepoUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repositories
     * @param array<string,mixed>|RepoListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoListResponse>
     *
     * @throws APIException
     */
    public function list(
        string $namespace,
        array|RepoListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param array<string,mixed>|RepoDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $name,
        array|RepoDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name Path param: the name of the repository
     * @param array<string,mixed>|RepoCommitsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoCommitsResponse>
     *
     * @throws APIException
     */
    public function commits(
        string $name,
        array|RepoCommitsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param array<string,mixed>|RepoCompactParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoCompactResponse>
     *
     * @throws APIException
     */
    public function compact(
        string $name,
        array|RepoCompactParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name_ path param: The name of the repository to fork
     * @param array<string,mixed>|RepoForkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoForkResponse>
     *
     * @throws APIException
     */
    public function fork(
        string $name_,
        array|RepoForkParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name Path param: The name the imported repository is created under: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     * @param array<string,mixed>|RepoImportParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoImportResponse>
     *
     * @throws APIException
     */
    public function import(
        string $name,
        array|RepoImportParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the blob
     * @param array<string,mixed>|RepoRetrieveBlobParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveBlob(
        string $hash,
        array|RepoRetrieveBlobParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name Path param: the repository name
     * @param array<string,mixed>|RepoRetrieveFileParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveFile(
        string $name,
        array|RepoRetrieveFileParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the commit
     * @param array<string,mixed>|RepoRetrieveGetParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetGetResponse>
     *
     * @throws APIException
     */
    public function retrieveGet(
        string $hash,
        array|RepoRetrieveGetParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the tree
     * @param array<string,mixed>|RepoRetrieveGet3Params $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetGet3Response>
     *
     * @throws APIException
     */
    public function retrieveGet3(
        string $hash,
        array|RepoRetrieveGet3Params $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name Path param: the repository name
     * @param array<string,mixed>|RepoRetrieveLogParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetLogResponse>
     *
     * @throws APIException
     */
    public function retrieveLog(
        string $name,
        array|RepoRetrieveLogParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name the repository name
     * @param array<string,mixed>|RepoRetrieveRawParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveRaw(
        string $name,
        array|RepoRetrieveRawParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param array<string,mixed>|RepoRetrieveRefsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetRefsResponse>
     *
     * @throws APIException
     */
    public function retrieveRefs(
        string $name,
        array|RepoRetrieveRefsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $name path param: The name of the repository whose tokens are listed
     * @param array<string,mixed>|RepoRetrieveTokensParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepoGetTokensResponse>
     *
     * @throws APIException
     */
    public function retrieveTokens(
        string $name,
        array|RepoRetrieveTokensParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
