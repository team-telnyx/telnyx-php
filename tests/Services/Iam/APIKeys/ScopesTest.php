<?php

namespace Tests\Services\Iam\APIKeys;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScopeResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ScopesTest extends TestCase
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

        $result = $this->client->iam->apiKeys->scopes->create(
            'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
            actions: ['phone_numbers.list', 'number_order.create', 'number.update'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->apiKeys->scopes->create(
            'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
            actions: ['phone_numbers.list', 'number_order.create', 'number.update'],
            effect: 'allow',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->apiKeys->scopes->update(
            '5d2e8f14-6a37-4b9c-8e01-7f3a9c2d4b66',
            id: 'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
            actions: ['phone_numbers.list', 'number_order.*'],
            effect: 'allow',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->apiKeys->scopes->update(
            '5d2e8f14-6a37-4b9c-8e01-7f3a9c2d4b66',
            id: 'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
            actions: ['phone_numbers.list', 'number_order.*'],
            effect: 'allow',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->iam->apiKeys->scopes->list(
            'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(APIKeyScope::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->apiKeys->scopes->delete(
            '9e4a1c7b-2d58-4f63-a0b9-3c6e8d1f5a27',
            id: 'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->apiKeys->scopes->delete(
            '9e4a1c7b-2d58-4f63-a0b9-3c6e8d1f5a27',
            id: 'KEY019A6C2E5B7D4F1A8C3E9B0D2F4A6C8E',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIKeyScopeResponse::class, $result);
    }
}
