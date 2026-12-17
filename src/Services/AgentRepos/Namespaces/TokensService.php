<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams\Scope;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenNewResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\TokensContract;

/**
 * Per-repository Git credentials.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TokensService implements TokensContract
{
    /**
     * @api
     */
    public TokensRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TokensRawService($client);
    }

    /**
     * @api
     *
     * Mints a token for one repository. The plaintext token is shown once, in this answer, and only its digest is stored. A token without an explicit scope defaults to write and one without an explicit ttl defaults to 86400 seconds; ttl must be between 60 seconds and one year.
     *
     * @param string $namespace the namespace that holds the repository the token may act on
     * @param string $repo the name of the repository the token may act on
     * @param Scope|value-of<Scope> $scope What the token lets a git client do; read or write. The default is write.
     * @param int $ttl The lifetime of the token, in seconds; between 60 and one year. The default is 86400, one day.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        string $repo,
        Scope|string $scope = 'write',
        int $ttl = 86400,
        RequestOptions|array|null $requestOptions = null,
    ): TokenNewResponse {
        $params = ['repo' => $repo, 'scope' => $scope, 'ttl' => $ttl];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($namespace, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Revokes the token with this id. The token is identified by id alone; the namespace in the path is not checked against the token record.
     *
     * @param string $id the identifier of the token to revoke
     * @param string $namespace the namespace of the request
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): TokenDeleteResponse {
        $params = ['namespace' => $namespace];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
