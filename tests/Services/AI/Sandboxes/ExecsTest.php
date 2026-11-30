<?php

namespace Tests\Services\AI\Sandboxes;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\AI\Sandboxes\Execs\Exec;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ExecsTest extends TestCase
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

        $result = $this->client->ai->sandboxes->execs->create(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            command: ['python', 'evaluate.py', '--split', 'test'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->create(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            command: ['python', 'evaluate.py', '--split', 'test'],
            env: ['LOG_LEVEL' => 'info'],
            timeout: 3600,
            workdir: '/app',
            idempotencyKey: 'x',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->retrieve(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->retrieve(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            wait: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->ai->sandboxes->execs->list(
            'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(Exec::class, $item);
        }
    }

    #[Test]
    public function testKill(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->kill(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testKillWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->kill(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            signal: 'SIGTERM',
            idempotencyKey: 'x',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }
}
