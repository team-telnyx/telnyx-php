<?php

namespace Tests\Services\Iam\ServiceAccounts\Tokens;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ActionsTest extends TestCase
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
    public function testActivate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->actions->activate(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testActivateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->actions->activate(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testDeactivate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->actions->deactivate(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }

    #[Test]
    public function testDeactivateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->serviceAccounts->tokens->actions->deactivate(
            'SAT01A1D0299A618C233DCFFB31B8490913',
            id: 'e6cd1ff6-6e3a-4ff3-88d5-2234142c1df2',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountTokenResponse::class, $result);
    }
}
