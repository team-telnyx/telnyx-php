<?php

namespace Tests\Services\AI\Sandboxes\Execs;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\Client;
use Telnyx\Core\Util;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class StdinTest extends TestCase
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
    public function testClose(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->stdin->close(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }

    #[Test]
    public function testCloseWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->sandboxes->execs->stdin->close(
            'exec-0192f1c9-3e2a-7b1d-8c4f-5a6b7c8d9e0f',
            sandboxID: 'sb-0192f1c2-7a4b-7c3e-9d1e-2f3a4b5c6d7e',
            idempotencyKey: 'x',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExecRespData::class, $result);
    }
}
