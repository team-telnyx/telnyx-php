<?php

namespace Tests\Services\Iam\Roles;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\Statements\RoleStatement;
use Telnyx\Iam\Roles\Statements\RoleStatementResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class StatementsTest extends TestCase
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

        $result = $this->client->iam->roles->statements->create(
            '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
            actions: ['phone_numbers.list', 'number_order.create', 'number.update'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->roles->statements->create(
            '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
            actions: ['phone_numbers.list', 'number_order.create', 'number.update'],
            conditions: ['ip' => ['string']],
            effect: 'allow',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->roles->statements->update(
            'f319340f-b0f0-4c3e-a0e5-d5f65bc1bc4a',
            roleID: '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
            actions: ['number.*', 'number_order.*', 'phone_numbers.list'],
            effect: 'allow',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->roles->statements->update(
            'f319340f-b0f0-4c3e-a0e5-d5f65bc1bc4a',
            roleID: '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
            actions: ['number.*', 'number_order.*', 'phone_numbers.list'],
            effect: 'allow',
            conditions: ['ip' => ['string']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->iam->roles->statements->list(
            '8c4a9715-0246-4c6f-9eca-390e13bd8af0'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(RoleStatement::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->roles->statements->delete(
            'a52c8e71-3d94-4f0b-b6e2-9c17d4f8a023',
            roleID: '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->iam->roles->statements->delete(
            'a52c8e71-3d94-4f0b-b6e2-9c17d4f8a023',
            roleID: '8c4a9715-0246-4c6f-9eca-390e13bd8af0',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(RoleStatementResponse::class, $result);
    }
}
