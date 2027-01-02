<?php

namespace Tests\Services\AgentRepos\Namespaces;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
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
use Telnyx\AgentRepos\Namespaces\Repos\RepoListResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoNewResponse;
use Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateResponse;
use Telnyx\Client;
use Telnyx\Core\Util;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ReposTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testCreate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->create(
            'namespace',
            name: 'run-42'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoNewResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->create(
            'namespace',
            name: 'run-42',
            defaultBranch: 'default_branch',
            description: 'Workspace for run 42',
            readOnly: true,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoNewResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieve(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieve(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->update(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoUpdateResponse::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->update(
            'name',
            namespace: 'namespace',
            defaultBranch: 'default_branch',
            description: 'description',
            readOnly: true,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoUpdateResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->list('namespace');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoListResponse::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->delete(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoDeleteResponse::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->delete(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoDeleteResponse::class, $result);
    }

    #[Test]
    public function testCommits(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->commits(
            'name',
            namespace: 'namespace',
            author: ['email' => 'agent@example.com', 'name' => 'agent'],
            branch: 'main',
            changes: [['path' => 'config.json']],
            message: 'Add config',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoCommitsResponse::class, $result);
    }

    #[Test]
    public function testCommitsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->commits(
            'name',
            namespace: 'namespace',
            author: ['email' => 'agent@example.com', 'name' => 'agent'],
            branch: 'main',
            changes: [
                [
                    'path' => 'config.json',
                    'contentBase64' => 'eyJkZWJ1ZyI6IHRydWV9Cg==',
                    'delete' => true,
                    'executable' => true,
                ],
            ],
            message: 'Add config',
            expectedHead: 'expected_head',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoCommitsResponse::class, $result);
    }

    #[Test]
    public function testCompact(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->compact(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoCompactResponse::class, $result);
    }

    #[Test]
    public function testCompactWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->compact(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoCompactResponse::class, $result);
    }

    #[Test]
    public function testFork(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->fork(
            'name',
            namespace: 'namespace',
            name: 'run-43'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoForkResponse::class, $result);
    }

    #[Test]
    public function testForkWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->fork(
            'name',
            namespace: 'namespace',
            name: 'run-43',
            defaultBranchOnly: true,
            description: 'description',
            readOnly: true,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoForkResponse::class, $result);
    }

    #[Test]
    public function testImport(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->import(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoImportResponse::class, $result);
    }

    #[Test]
    public function testImportWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->import(
            'name',
            namespace: 'namespace',
            branch: 'branch',
            depth: 1,
            github: 'pallets/flask',
            readOnly: true,
            url: 'url',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoImportResponse::class, $result);
    }

    #[Test]
    public function testRetrieveBlob(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveBlob(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveBlobWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveBlob(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveFile(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveFile(
            'name',
            namespace: 'namespace',
            path: 'path'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveFileWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveFile(
            'name',
            namespace: 'namespace',
            path: 'path',
            ref: 'ref'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveGet(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveGet(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveGetWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveGet(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveGet3(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveGet3(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetGet3Response::class, $result);
    }

    #[Test]
    public function testRetrieveGet3WithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveGet3(
            'ecc2efdd09bd231a9ad9bd2aada37aa7ccc3d38a',
            namespace: 'namespace',
            name: 'name',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetGet3Response::class, $result);
    }

    #[Test]
    public function testRetrieveLog(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveLog(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetLogResponse::class, $result);
    }

    #[Test]
    public function testRetrieveLogWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveLog(
            'name',
            namespace: 'namespace',
            limit: 1,
            offset: 0,
            ref: 'ref'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetLogResponse::class, $result);
    }

    #[Test]
    public function testRetrieveRaw(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveRaw(
            'name',
            namespace: 'namespace',
            ref: 'ref',
            path: 'path'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveRawWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveRaw(
            'name',
            namespace: 'namespace',
            ref: 'ref',
            path: 'path'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testRetrieveRefs(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveRefs(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetRefsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveRefsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveRefs(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetRefsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveTokens(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveTokens(
            'name',
            namespace: 'namespace'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetTokensResponse::class, $result);
    }

    #[Test]
    public function testRetrieveTokensWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->agentRepos->namespaces->repos->retrieveTokens(
            'name',
            namespace: 'namespace',
            pageNumber: 1,
            pageSize: 1,
            state: 'active',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RepoGetTokensResponse::class, $result);
    }
}
