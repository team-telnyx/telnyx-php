<?php

declare(strict_types=1);

namespace Telnyx\Services\AgentRepos\Namespaces;

use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams\Scope;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteParams;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenDeleteResponse;
use Telnyx\AgentRepos\Namespaces\Tokens\TokenNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AgentRepos\Namespaces\TokensRawContract;

/**
 * Per-repository Git credentials.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TokensRawService implements TokensRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Mints a token for one repository. The plaintext token is shown once, in this answer, and only its digest is stored. A token without an explicit scope defaults to write and one without an explicit ttl defaults to 86400 seconds; ttl must be between 60 seconds and one year.
     *
     * @param string $namespace the namespace that holds the repository the token may act on
     * @param array{
     *   repo: string, scope?: Scope|value-of<Scope>, ttl?: int
     * }|TokenCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        array|TokenCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['agent_repos/namespaces/%1$s/tokens', $namespace],
            body: (object) $parsed,
            options: $options,
            convert: TokenNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Revokes the token with this id. The token is identified by id alone; the namespace in the path is not checked against the token record.
     *
     * @param string $id the identifier of the token to revoke
     * @param array{namespace: string}|TokenDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        array|TokenDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['agent_repos/namespaces/%1$s/tokens/%2$s', $namespace, $id],
            options: $options,
            convert: TokenDeleteResponse::class,
        );
    }
}
