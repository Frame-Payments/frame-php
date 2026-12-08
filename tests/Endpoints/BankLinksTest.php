<?php

namespace Frame\Tests\Endpoints;

use Frame\Client;
use Frame\Endpoints\BankLinks;
use Frame\Models\BankLinks\BankLink;
use Frame\Models\BankLinks\BankLinkCreateRequest;
use Frame\Tests\TestCase;
use Mockery;

class BankLinksTest extends TestCase
{
    private $bankLinksEndpoint;
    private $mockClient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockClient = Mockery::mock('alias:' . Client::class);
        $this->bankLinksEndpoint = new BankLinks();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function getSampleBankLinkData(): array
    {
        return [
            'id' => 'bl_1234567890abcdef',
            'object' => 'bank_link',
            'account_id' => 'acct_1234567890abcdef',
            'payment_method_id' => null,
            'status' => 'pending',
            'institution_name' => 'Chase',
            'last_four' => '6789',
            'created' => 1745107200,
            'updated' => 1745107200,
            'livemode' => false,
        ];
    }

    public function testCreate()
    {
        $createRequest = new BankLinkCreateRequest(
            account: 'acct_1234567890abcdef',
            connectionId: 'conn_1',
        );
        $sampleData = $this->getSampleBankLinkData();

        $this->mockClient
            ->shouldReceive('post')
            ->once()
            ->with('/v1/bank_links', $createRequest->toArray())
            ->andReturn($sampleData);

        $bankLink = $this->bankLinksEndpoint->create($createRequest);

        $this->assertInstanceOf(BankLink::class, $bankLink);
        $this->assertEquals($sampleData['id'], $bankLink->id);
        $this->assertEquals('pending', $bankLink->status);
        $this->assertNull($bankLink->paymentMethodId);
    }

    public function testRetrieve()
    {
        $sampleData = $this->getSampleBankLinkData();

        $this->mockClient
            ->shouldReceive('get')
            ->once()
            ->with('/v1/bank_links/bl_1234567890abcdef')
            ->andReturn($sampleData);

        $bankLink = $this->bankLinksEndpoint->retrieve('bl_1234567890abcdef');

        $this->assertInstanceOf(BankLink::class, $bankLink);
        $this->assertEquals($sampleData['id'], $bankLink->id);
        $this->assertEquals('pending', $bankLink->status);
    }
}
