<?php

namespace Tests\Services\Enterprises;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\Enterprises\Reputation\EnterpriseReputationPublicWrapped;
use Telnyx\Enterprises\Reputation\ReputationCheckFrequency;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ReputationTest extends TestCase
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
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->retrieve(
            '4a6192a4-573d-446d-b3ce-aff9117272a6'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testDisable(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->disable(
            '4a6192a4-573d-446d-b3ce-aff9117272a6'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testEnable(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->enable(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            loaDocumentID: '2a7e8337-e803-4057-a4ae-26c40eb0bc6c',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testEnableWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->enable(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            loaDocumentID: '2a7e8337-e803-4057-a4ae-26c40eb0bc6c',
            checkFrequency: ReputationCheckFrequency::BUSINESS_DAILY,
            loaTemplateVersion: 'reputation_loa_v2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testUpdateFrequency(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->updateFrequency(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            checkFrequency: ReputationCheckFrequency::WEEKLY,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testUpdateFrequencyWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->updateFrequency(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            checkFrequency: ReputationCheckFrequency::WEEKLY,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testUpdateWebhook(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->updateWebhook(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            webhookURL: 'https://example.com/webhooks/telnyx',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }

    #[Test]
    public function testUpdateWebhookWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->enterprises->reputation->updateWebhook(
            '4a6192a4-573d-446d-b3ce-aff9117272a6',
            webhookURL: 'https://example.com/webhooks/telnyx',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EnterpriseReputationPublicWrapped::class, $result);
    }
}
