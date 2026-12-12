<?php

namespace Tests\Services;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\Iam\IamExplainResponse;
use Telnyx\Iam\IamGetAccessLogsResponse;
use Telnyx\Iam\IamSimulateResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class IamTest extends TestCase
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
    public function testExplain(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->explain(
            action: 'number_order.create',
            authMethod: 'oauth2',
            principalID: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            principalType: 'service_account',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(IamExplainResponse::class, $result);
    }

    #[Test]
    public function testExplainWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->explain(
            action: 'number_order.create',
            authMethod: 'oauth2',
            principalID: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
            principalType: 'service_account',
            ip: 'ip',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(IamExplainResponse::class, $result);
    }

    #[Test]
    public function testRetrieveAccessLogs(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->retrieveAccessLogs();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(IamGetAccessLogsResponse::class, $result);
    }

    #[Test]
    public function testSimulate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->simulate(
            principalID: 'b1d7e2c4-9a3f-4e58-8c61-0f2a7d5e9b13',
            principalType: 'user',
            requests: [
                ['action' => 'number_order.create', 'authMethod' => 'oauth2'],
                ['action' => 'number.delete', 'authMethod' => 'oauth2'],
            ],
            withRoleIDs: ['8c4a9715-0246-4c6f-9eca-390e13bd8af0'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(IamSimulateResponse::class, $result);
    }

    #[Test]
    public function testSimulateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->simulate(
            principalID: 'b1d7e2c4-9a3f-4e58-8c61-0f2a7d5e9b13',
            principalType: 'user',
            requests: [
                [
                    'action' => 'number_order.create',
                    'authMethod' => 'oauth2',
                    'ip' => 'ip',
                ],
                ['action' => 'number.delete', 'authMethod' => 'oauth2', 'ip' => 'ip'],
            ],
            withRoleIDs: ['8c4a9715-0246-4c6f-9eca-390e13bd8af0'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(IamSimulateResponse::class, $result);
    }
}
