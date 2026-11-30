<?php

namespace Tests\Services;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\AI\AIGetConversationHistoriesResponse;
use Telnyx\AI\AIGetSandboxAccessResponse;
use Telnyx\AI\AIGetSandboxGPUTypesResponse;
use Telnyx\AI\AISummarizeResponse;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class AITest extends TestCase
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
    public function testRetrieveConversationHistories(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->ai->retrieveConversationHistories(
            q: 'customer called about billing issue'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(AIGetConversationHistoriesResponse::class, $item);
        }
    }

    #[Test]
    public function testRetrieveConversationHistoriesWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->ai->retrieveConversationHistories(
            q: 'customer called about billing issue',
            filterIngestedAtGte: new \DateTimeImmutable('2026-01-01T00:00:00Z'),
            filterIngestedAtLte: new \DateTimeImmutable('2026-12-31T23:59:59Z'),
            filterRecordCreatedAtGte: new \DateTimeImmutable('2026-01-01T00:00:00Z'),
            filterRecordCreatedAtLte: new \DateTimeImmutable('2026-12-31T23:59:59Z'),
            filterRecordID: 'rec-001',
            filterRegionIn: 'USA,DEU',
            filterRetention: 'filter[retention]',
            filterUserID: 'user-123',
            minScore: 0.5,
            pageNumber: 1,
            pageSize: 10,
            region: 'USA',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(AIGetConversationHistoriesResponse::class, $item);
        }
    }

    #[Test]
    public function testRetrieveSandboxAccess(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->retrieveSandboxAccess();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AIGetSandboxAccessResponse::class, $result);
    }

    #[Test]
    public function testRetrieveSandboxGPUTypes(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->retrieveSandboxGPUTypes();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AIGetSandboxGPUTypesResponse::class, $result);
    }

    #[Test]
    public function testSummarize(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->summarize(
            bucket: 'string',
            filename: 'string'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AISummarizeResponse::class, $result);
    }

    #[Test]
    public function testSummarizeWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->summarize(
            bucket: 'string',
            filename: 'string',
            systemPrompt: 'string',
            idempotencyKey: '8e03978e-40d5-43e8-bc93-6894a57f9326',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AISummarizeResponse::class, $result);
    }
}
