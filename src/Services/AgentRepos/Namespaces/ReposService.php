<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces;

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
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\ReposContract;
use Telnyx\Services\AgentRepos\Namespaces\Repos\BranchesService;

/**
 * @phpstan-import-type AuthorShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author
 * @phpstan-import-type ChangeShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ReposService implements ReposContract
{
    /**
     * @api
     */
    public ReposRawService $raw;

    /**
     * @api
     */
    public BranchesService $branches;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ReposRawService($client);
        $this->branches = new BranchesService($client);
    }

    /**
     * @api
     *
     * Creates one repository and mints its first write token. The token plaintext is shown once in this answer and never stored.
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
    ): RepoNewResponse {
        $params = array_filter(
            [
                'name' => $name,
                'defaultBranch' => $defaultBranch ?? Omitted::VALUE,
                'description' => $description ?? Omitted::VALUE,
                'readOnly' => $readOnly ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($namespace, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * One repository's view. The view carries no token.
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
    ): RepoGetResponse {
        $params = ['namespace' => $namespace];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Changes the fields the body names on a snapshot of the repository and writes the change with one conditional swap of the manifest. A field the body leaves out stays as it is. A repository that changed underneath the snapshot answers 409.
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
    ): RepoUpdateResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'defaultBranch' => $defaultBranch ?? Omitted::VALUE,
                'description' => $description ?? Omitted::VALUE,
                'readOnly' => $readOnly ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * One page of one namespace's repositories. The order and the matching repositories come from the sort, direction and search query parameters; the page continues from the cursor query parameter.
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
    ): RepoListResponse {
        $params = array_filter(
            [
                'cursor' => $cursor ?? Omitted::VALUE,
                'direction' => $direction,
                'limit' => $limit,
                'search' => $search ?? Omitted::VALUE,
                'sort' => $sort,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($namespace, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes the repository's manifest. Object files no manifest names are removed later by the sweep.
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
    ): RepoDeleteResponse {
        $params = ['namespace' => $namespace];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Writes one commit on a branch for callers that have no git client. The branch's current head is the commit's parent; a branch that does not exist yet is created. Like a push, the object files go first and the manifest is swapped second.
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
    ): RepoCommitsResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'author' => $author,
                'branch' => $branch,
                'changes' => $changes,
                'message' => $message,
                'expectedHead' => $expectedHead ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->commits($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Merges the repository's pack files into one new pack and swaps the manifest. The change is one conditional write of the manifest: when the repository changed during the compaction, nothing was written and the request may be repeated. A repository with zero or one pack is returned unchanged. The request carries no body; any body is ignored.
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
    ): RepoCompactResponse {
        $params = ['namespace' => $namespace];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->compact($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * The fork's manifest names the same object files as its parent; nothing is copied in the bucket. A write token for the fork is minted; the plaintext is shown once here and never stored.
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
    ): RepoForkResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'name' => $name,
                'defaultBranchOnly' => $defaultBranchOnly ?? Omitted::VALUE,
                'description' => $description ?? Omitted::VALUE,
                'readOnly' => $readOnly ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->fork($name_, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Starts a background job that creates the repository and imports the git source the body names into it, and answers at once with the repository view marked "importing" plus a fresh write token. A namespace that does not exist is created. The token plaintext is shown once here and never stored.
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
    ): RepoImportResponse {
        $params = array_filter(
            [
                'namespace' => $namespace,
                'branch' => $branch ?? Omitted::VALUE,
                'depth' => $depth ?? Omitted::VALUE,
                'github' => $github ?? Omitted::VALUE,
                'readOnly' => $readOnly ?? Omitted::VALUE,
                'url' => $url ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->import($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Answers the raw bytes of the blob that hash names, as application/octet-stream. A hash that names a commit, tree or tag is 404.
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
    ): string {
        $params = ['namespace' => $namespace, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveBlob($hash, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Answers the bytes of the file at the path query parameter in the commit the ref resolves to, as application/octet-stream.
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
    ): string {
        $params = ['namespace' => $namespace, 'path' => $path, 'ref' => $ref];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveFile($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Answers one commit in the same git-native shape as a log item, plus tree.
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
    ): RepoGetGetResponse {
        $params = ['namespace' => $namespace, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveGet($hash, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Answers the immediate entries of the tree that hash names, sorted by name; entries of subtrees are not included.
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
    ): RepoGetGet3Response {
        $params = ['namespace' => $namespace, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveGet3($hash, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Walks the first-parent chain from the commit the ref resolves to. An empty ref is HEAD; a ref that does not resolve yields an empty log rather than an error.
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
    ): RepoGetLogResponse {
        $params = [
            'namespace' => $namespace,
            'limit' => $limit,
            'offset' => $offset,
            'ref' => $ref,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveLog($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Serves the bytes of the file at path in the tree of ref. The Content-Type comes from the path's extension, falling back to sniffing; HTML, SVG and JavaScript are never served as such but as text/plain; charset=utf-8.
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
    ): string {
        $params = ['namespace' => $namespace, 'ref' => $ref, 'path' => $path];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveRaw($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * One item per ref of the repository, sorted by name, with a leading HEAD item describing where HEAD points. HEAD itself is not among the listed refs; it appears only in the leading item.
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
    ): RepoGetRefsResponse {
        $params = ['namespace' => $namespace];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveRefs($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the tokens of one repository, filtered by state. The plaintext of a token is never part of any answer. The matching list is ordered by created_at, newest first, and returned as one page of the page-numbered pagination.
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
    ): RepoGetTokensResponse {
        $params = [
            'namespace' => $namespace,
            'pageNumber' => $pageNumber,
            'pageSize' => $pageSize,
            'state' => $state,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveTokens($name, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
