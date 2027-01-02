<?php

namespace Tests\Services\AI;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\AI\Sandboxes\Sandbox;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse;
use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse;
use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class SandboxesTest extends TestCase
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

        $result = $this->client->ai->sandboxes->create(
            gpu: ['count' => 8, 'type' => 'B300'],
            image: ['ref' => 'ghcr.io/acme/trainer:1.4'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->create(
            gpu: ['count' => 8, 'type' => 'B300'],
            image: ['ref' => 'ghcr.io/acme/trainer:1.4'],
            blockNetwork: true,
            cidrAllowlist: ['string'],
            command: ['python', 'train.py'],
            env: ['EPOCHS' => '3'],
            idleTimeout: 1,
            logBucket: '36.9',
            name: 'train-run-42',
            queueTimeout: 1800,
            readinessProbe: ['tcpPort' => 1, 'exec' => null],
            secrets: ['_1k__0'],
            tags: ['project' => 'llm-ft'],
            timeout: 36000,
            workdir: '/app',
            idempotencyKey: 'x',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->retrieve(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->update(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            tags: ['project' => 'llm-ft', 'stage' => 'eval'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->update(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            tags: ['project' => 'llm-ft', 'stage' => 'eval'],
            idempotencyKey: 'x',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->ai->sandboxes->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(Sandbox::class, $item);
        }
    }

    #[Test]
    public function testRetrieveLogs(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->retrieveLogs(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxGetLogsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveMetrics(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->retrieveMetrics(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxGetMetricsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWait(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->retrieveWait(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }

    #[Test]
    public function testTerminate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->terminate(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SandboxRespData::class, $result);
    }
}
