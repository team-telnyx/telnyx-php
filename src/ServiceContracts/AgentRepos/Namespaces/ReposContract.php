<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCompactResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoForkResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGet3Response;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetLogResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetRefsResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetTokensResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoImportResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Direction;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Sort;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoNewResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveTokensParams\State;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type AuthorShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author
 * @phpstan-import-type ChangeShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ReposContract
{
    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repositories
     * @param string $name 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit
     * @param string $defaultBranch named without its refs/heads/ prefix
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        string $name,
        ?string $defaultBranch = null,
        ?string $description = null,
        ?bool $readOnly = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepoNewResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param string $namespace the namespace of the repository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $name,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetResponse;

    /**
     * @api
     *
     * @param string $name path param: The name of the repository
     * @param string $namespace path param: The namespace of the repository
     * @param string $defaultBranch Body param: a valid branch name, without its refs/heads/ prefix; does not move HEAD
     * @param string $description Body param: at most 500 characters; an empty string clears it
     * @param bool $readOnly Body param: a present false lifts the flag
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $name,
        string $namespace,
        ?string $defaultBranch = null,
        ?string $description = null,
        ?bool $readOnly = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepoUpdateResponse;

    /**
     * @api
     *
     * @param string $namespace the namespace that holds the repositories
     * @param string $cursor Opaque continuation token from a previous page's meta.next_cursor; the page starts with the first repository named after the cursor's repository.
     * @param Direction|value-of<Direction> $direction the order of the sort field: asc or desc
     * @param int $limit page size; must be an integer between 1 and 200
     * @param string $search keep only the repositories whose name or description contains this text
     * @param Sort|value-of<Sort> $sort The field the page is ordered by. The order within one sort value is by name.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $namespace,
        ?string $cursor = null,
        Direction|string $direction = 'desc',
        int $limit = 50,
        ?string $search = null,
        Sort|string $sort = 'created_at',
        RequestOptions|array|null $requestOptions = null,
    ): RepoListResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param string $namespace the namespace of the repository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $name,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): RepoDeleteResponse;

    /**
     * @api
     *
     * @param string $name Path param: the name of the repository
     * @param string $namespace Path param: the namespace of the repository
     * @param Author|AuthorShape $author Body param: the identity the commit names as its author and committer
     * @param string $branch Body param: the branch to commit on; created when it does not exist
     * @param list<Change|ChangeShape> $changes Body param
     * @param string $message Body param: the commit message; required
     * @param string $expectedHead Body param: when set, the commit is written only when the branch is at this hash; a stale value is 409
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function commits(
        string $name,
        string $namespace,
        Author|array $author,
        string $branch,
        array $changes,
        string $message,
        ?string $expectedHead = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepoCommitsResponse;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param string $namespace the namespace of the repository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function compact(
        string $name,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): RepoCompactResponse;

    /**
     * @api
     *
     * @param string $name_ path param: The name of the repository to fork
     * @param string $namespace path param: The namespace of the parent and of the fork
     * @param string $name Body param: name of the fork: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit
     * @param bool $defaultBranchOnly Body param: with true the fork carries only HEAD and the default branch's ref, not every ref of the parent
     * @param string $description Body param
     * @param bool $readOnly Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function fork(
        string $name_,
        string $namespace,
        string $name,
        ?bool $defaultBranchOnly = null,
        ?string $description = null,
        ?bool $readOnly = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepoForkResponse;

    /**
     * @api
     *
     * @param string $name Path param: The name the imported repository is created under: 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     * @param string $namespace path param: The namespace the imported repository is created in
     * @param string $branch Body param: the branch to import; the default when absent
     * @param int $depth Body param: accepted for compatibility; the full history is imported whatever the value. Truncated (shallow) imports are not supported yet.
     * @param string $github Body param: a GitHub repository as owner/name, imported from https://github.com/owner/name.git. A body names exactly one of url and github.
     * @param bool $readOnly Body param
     * @param string $url Body param: the git source to import; the service refuses URLs it does not allow. A body names exactly one of url and github.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function import(
        string $name,
        string $namespace,
        ?string $branch = null,
        ?int $depth = null,
        ?string $github = null,
        ?bool $readOnly = null,
        ?string $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepoImportResponse;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the blob
     * @param string $namespace the namespace holding the repository
     * @param string $name the repository name
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveBlob(
        string $hash,
        string $namespace,
        string $name,
        RequestOptions|array|null $requestOptions = null,
    ): string;

    /**
     * @api
     *
     * @param string $name Path param: the repository name
     * @param string $namespace Path param: the namespace holding the repository
     * @param string $path Query param: the path of the file in the commit's tree
     * @param string $ref Query param: the ref to read at: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveFile(
        string $name,
        string $namespace,
        string $path,
        string $ref = '',
        RequestOptions|array|null $requestOptions = null,
    ): string;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the commit
     * @param string $namespace the namespace holding the repository
     * @param string $name the repository name
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveGet(
        string $hash,
        string $namespace,
        string $name,
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetGetResponse;

    /**
     * @api
     *
     * @param string $hash the 40 lowercase hex hash of the tree
     * @param string $namespace the namespace holding the repository
     * @param string $name the repository name
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveGet3(
        string $hash,
        string $namespace,
        string $name,
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetGet3Response;

    /**
     * @api
     *
     * @param string $name Path param: the repository name
     * @param string $namespace Path param: the namespace holding the repository
     * @param int $limit Query param: how many commits to return, from 1 to 1000
     * @param int $offset Query param: how many commits of the chain to skip before the first entry
     * @param string $ref Query param: the ref to walk: empty or HEAD is the default branch head, a branch name, a tag name, or a 40 hex hash
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveLog(
        string $name,
        string $namespace,
        int $limit = 50,
        int $offset = 0,
        string $ref = '',
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetLogResponse;

    /**
     * @api
     *
     * @param string $name the repository name
     * @param string $namespace the namespace holding the repository
     * @param string $ref the ref to read at: HEAD, a branch name, a tag name, or a 40 hex hash
     * @param string $path the path of the file in the commit's tree; it may contain slashes
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRaw(
        string $name,
        string $namespace,
        string $ref,
        string $path,
        RequestOptions|array|null $requestOptions = null,
    ): string;

    /**
     * @api
     *
     * @param string $name the name of the repository
     * @param string $namespace the namespace of the repository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRefs(
        string $name,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetRefsResponse;

    /**
     * @api
     *
     * @param string $name path param: The name of the repository whose tokens are listed
     * @param string $namespace path param: The namespace that holds the repository
     * @param int $pageNumber Query param: The 1-based page number to answer; the default is 1. page is also accepted as the plain spelling page.
     * @param int $pageSize Query param: The page size, an integer from 1 to 100; the default is 30. per_page is also accepted as the plain spelling.
     * @param State|value-of<State> $state query param: Which tokens to list: active (the default), expired, revoked or all, judged at the time of the request
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveTokens(
        string $name,
        string $namespace,
        int $pageNumber = 1,
        int $pageSize = 30,
        State|string $state = 'active',
        RequestOptions|array|null $requestOptions = null,
    ): RepoGetTokensResponse;
}
