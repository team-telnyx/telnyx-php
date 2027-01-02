<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change;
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
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Direction;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Sort;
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
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveTokensParams\State;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateParams;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\ReposRawContract;

/**
 * @phpstan-import-type AuthorShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author
 * @phpstan-import-type ChangeShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ReposRawService implements ReposRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates one repository and mints its first write token. The token plaintext is shown once in this answer and never stored.
     *
     * @param string $namespace the namespace that holds the repositories
     * @param array{
     *   name: string, defaultBranch?: string, description?: string, readOnly?: bool
     * }|RepoCreateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['agent_repos/namespaces/%1$s/repos', $namespace],
            body: (object) $parsed,
            options: $options,
            convert: RepoNewResponse::class,
        );
    }

    /**
     * @api
     *
     * One repository's view. The view carries no token.
     *
     * @param string $name the name of the repository
     * @param array{namespace: string}|RepoRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s', $namespace, $name],
            options: $options,
            convert: RepoGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Changes the fields the body names on a snapshot of the repository and writes the change with one conditional swap of the manifest. A field the body leaves out stays as it is. A repository that changed underneath the snapshot answers 409.
     *
     * @param string $name path param: The name of the repository
     * @param array{
     *   namespace: string,
     *   defaultBranch?: string,
     *   description?: string,
     *   readOnly?: bool,
     * }|RepoUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s', $namespace, $name],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: RepoUpdateResponse::class,
        );
    }

    /**
     * @api
     *
     * One page of one namespace's repositories. The order and the matching repositories come from the sort, direction and search query parameters; the page continues from the cursor query parameter.
     *
     * @param string $namespace the namespace that holds the repositories
     * @param array{
     *   cursor?: string,
     *   direction?: Direction|value-of<Direction>,
     *   limit?: int,
     *   search?: string,
     *   sort?: Sort|value-of<Sort>,
     * }|RepoListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s/repos', $namespace],
            query: $parsed,
            options: $options,
            convert: RepoListResponse::class,
        );
    }

    /**
     * @api
     *
     * Deletes the repository's manifest. Object files no manifest names are removed later by the sweep.
     *
     * @param string $name the name of the repository
     * @param array{namespace: string}|RepoDeleteParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s', $namespace, $name],
            options: $options,
            convert: RepoDeleteResponse::class,
        );
    }

    /**
     * @api
     *
     * Writes one commit on a branch for callers that have no git client. The branch's current head is the commit's parent; a branch that does not exist yet is created. Like a push, the object files go first and the manifest is swapped second.
     *
     * @param string $name Path param: the name of the repository
     * @param array{
     *   namespace: string,
     *   author: Author|AuthorShape,
     *   branch: string,
     *   changes: list<Change|ChangeShape>,
     *   message: string,
     *   expectedHead?: string,
     * }|RepoCommitsParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoCommitsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/commits', $namespace, $name,
            ],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: RepoCommitsResponse::class,
        );
    }

    /**
     * @api
     *
     * Merges the repository's pack files into one new pack and swaps the manifest. The change is one conditional write of the manifest: when the repository changed during the compaction, nothing was written and the request may be repeated. A repository with zero or one pack is returned unchanged. The request carries no body; any body is ignored.
     *
     * @param string $name the name of the repository
     * @param array{namespace: string}|RepoCompactParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoCompactParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/compact', $namespace, $name,
            ],
            options: $options,
            convert: RepoCompactResponse::class,
        );
    }

    /**
     * @api
     *
     * The fork's manifest names the same object files as its parent; nothing is copied in the bucket. A write token for the fork is minted; the plaintext is shown once here and never stored.
     *
     * @param string $name_ path param: The name of the repository to fork
     * @param array{
     *   namespace: string,
     *   name: string,
     *   defaultBranchOnly?: bool,
     *   description?: string,
     *   readOnly?: bool,
     * }|RepoForkParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoForkParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s/fork', $namespace, $name_],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: RepoForkResponse::class,
        );
    }

    /**
     * @api
     *
     * Starts a background job that creates the repository and imports the git source the body names into it, and answers at once with the repository view marked "importing" plus a fresh write token. A namespace that does not exist is created. The token plaintext is shown once here and never stored.
     *
     * @param string $name Path param: The name the imported repository is created under: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     * @param array{
     *   namespace: string,
     *   branch?: string,
     *   depth?: int,
     *   github?: string,
     *   readOnly?: bool,
     *   url?: string,
     * }|RepoImportParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoImportParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/import', $namespace, $name,
            ],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: RepoImportResponse::class,
        );
    }

    /**
     * @api
     *
     * Answers the raw bytes of the blob that hash names, as application/octet-stream. A hash that names a commit, tree or tag is 404.
     *
     * @param string $hash the 40 lowercase hex hash of the blob
     * @param array{namespace: string, name: string}|RepoRetrieveBlobParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveBlobParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $name = $parsed['name'];
        unset($parsed['name']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/blob/%3$s',
                $namespace,
                $name,
                $hash,
            ],
            headers: ['Accept' => 'application/octet-stream'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Answers the bytes of the file at the path query parameter in the commit the ref resolves to, as application/octet-stream.
     *
     * @param string $name Path param: the repository name
     * @param array{
     *   namespace: string, path: string, ref?: string
     * }|RepoRetrieveFileParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveFileParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s/file', $namespace, $name],
            query: $parsed,
            headers: ['Accept' => 'application/octet-stream'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Answers one commit in the same git-native shape as a log item, plus tree.
     *
     * @param string $hash the 40 lowercase hex hash of the commit
     * @param array{namespace: string, name: string}|RepoRetrieveGetParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveGetParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $name = $parsed['name'];
        unset($parsed['name']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/commit/%3$s',
                $namespace,
                $name,
                $hash,
            ],
            options: $options,
            convert: RepoGetGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Answers the immediate entries of the tree that hash names, sorted by name; entries of subtrees are not included.
     *
     * @param string $hash the 40 lowercase hex hash of the tree
     * @param array{namespace: string, name: string}|RepoRetrieveGet3Params $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveGet3Params::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $name = $parsed['name'];
        unset($parsed['name']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/tree/%3$s',
                $namespace,
                $name,
                $hash,
            ],
            options: $options,
            convert: RepoGetGet3Response::class,
        );
    }

    /**
     * @api
     *
     * Walks the first-parent chain from the commit the ref resolves to. An empty ref is HEAD; a ref that does not resolve yields an empty log rather than an error.
     *
     * @param string $name Path param: the repository name
     * @param array{
     *   namespace: string, limit?: int, offset?: int, ref?: string
     * }|RepoRetrieveLogParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveLogParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s/log', $namespace, $name],
            query: $parsed,
            options: $options,
            convert: RepoGetLogResponse::class,
        );
    }

    /**
     * @api
     *
     * Serves the bytes of the file at path in the tree of ref. The Content-Type comes from the path's extension, falling back to sniffing; HTML, SVG and JavaScript are never served as such but as text/plain; charset=utf-8.
     *
     * @param string $name the repository name
     * @param array{
     *   namespace: string, ref: string, path: string
     * }|RepoRetrieveRawParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveRawParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $ref = $parsed['ref'];
        unset($parsed['ref']);
        $path = $parsed['path'];
        unset($parsed['path']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/raw/%3$s/%4$s',
                $namespace,
                $name,
                $ref,
                $path,
            ],
            headers: ['Accept' => '*/*'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * One item per ref of the repository, sorted by name, with a leading HEAD item describing where HEAD points. HEAD itself is not among the listed refs; it appears only in the leading item.
     *
     * @param string $name the name of the repository
     * @param array{namespace: string}|RepoRetrieveRefsParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveRefsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['agent_repos/namespaces/%1$s/repos/%2$s/refs', $namespace, $name],
            options: $options,
            convert: RepoGetRefsResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the tokens of one repository, filtered by state. The plaintext of a token is never part of any answer. The matching list is ordered by created_at, newest first, and returned as one page of the page-numbered pagination.
     *
     * @param string $name path param: The name of the repository whose tokens are listed
     * @param array{
     *   namespace: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   state?: State|value-of<State>,
     * }|RepoRetrieveTokensParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepoRetrieveTokensParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'agent_repos/namespaces/%1$s/repos/%2$s/tokens', $namespace, $name,
            ],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: RepoGetTokensResponse::class,
        );
    }
}
