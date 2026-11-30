<?php

namespace Tests\Services\Messaging10dlc\Brand;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\Util;
use Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ExternalVettingTest extends TestCase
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
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messaging10dlc->brand->externalVetting->list(
            'brandId'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsList($result);
    }

    #[Test]
    public function testImports(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messaging10dlc->brand->externalVetting->imports(
            'brandId',
            evpID: 'Evpid',
            vettingID: 'Vettingid'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExternalVetting10dlc::class, $result);
    }

    #[Test]
    public function testImportsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messaging10dlc->brand->externalVetting->imports(
            'brandId',
            evpID: 'Evpid',
            vettingID: 'Vettingid',
            vettingToken: 'Vettingtoken',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExternalVetting10dlc::class, $result);
    }

    #[Test]
    public function testOrder(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messaging10dlc->brand->externalVetting->order(
            'brandId',
            evpID: 'Evpid',
            vettingClass: 'Vettingclass'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExternalVetting10dlc::class, $result);
    }

    #[Test]
    public function testOrderWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messaging10dlc->brand->externalVetting->order(
            'brandId',
            evpID: 'Evpid',
            vettingClass: 'Vettingclass'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ExternalVetting10dlc::class, $result);
    }
}
