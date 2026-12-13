<?php

namespace Tests\Services\Iam\ServiceAccounts;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class FederatedCredentialsTest extends TestCase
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

        $result = $this->client->iam->serviceAccounts->federatedCredentials->create(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            params: ['owner' => 'acme', 'repository' => 'voice-ivr'],
            type: 'github',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ServiceAccountFederatedCredentialResponse::class,
            $result
        );
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->federatedCredentials->create(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            params: [
                'owner' => 'acme',
                'repository' => 'voice-ivr',
                'ref' => 'refs/heads/main',
            ],
            type: 'github',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ServiceAccountFederatedCredentialResponse::class,
            $result
        );
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->iam->serviceAccounts->federatedCredentials->list(
            'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(ServiceAccountFederatedCredential::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->federatedCredentials->delete(
            '7c9e6679-7425-40de-944b-e07fc1f90ae7',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ServiceAccountFederatedCredentialResponse::class,
            $result
        );
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->federatedCredentials->delete(
            '7c9e6679-7425-40de-944b-e07fc1f90ae7',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ServiceAccountFederatedCredentialResponse::class,
            $result
        );
    }
}
