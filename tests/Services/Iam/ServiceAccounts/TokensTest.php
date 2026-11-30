<?php

namespace Tests\Services\Iam\ServiceAccounts;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class TokensTest extends TestCase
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

        $result = $this->client->iam->serviceAccounts->tokens->create(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            name: 'release-pipeline'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TokenNewResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->create(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            name: 'release-pipeline',
            expiresAt: new \DateTimeImmutable('2027-05-24T00:00:00Z'),
            tags: ['ci'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TokenNewResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->retrieve(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->retrieve(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->update(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->update(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            name: 'x',
            tags: ['ci', 'numbers'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->iam->serviceAccounts->tokens->list(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(ServiceAccountToken::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->delete(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->delete(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }
}
