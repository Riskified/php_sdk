<?php

namespace Riskified\Tests\OrderWebhook\Model;

use PHPUnit\Framework\TestCase;
use Riskified\Common\Riskified;
use Riskified\OrderWebhook\Model\KycDetails;

class KycDetailsTest extends TestCase {
    const UPDATED_AT = '2025-03-11T09:42:11+00:00';

    protected function tearDown(): void {
        Riskified::$legacy_wire_format = false;
    }

    public function testDocumentedFieldsSerialize(): void {
        $kyc = new KycDetails([
            'vendor_name' => 'socure',
            'updated_at' => self::UPDATED_AT,
            'kyc_verified' => true,
            'kyc_type' => 'soft',
        ]);

        $this->assertTrue($kyc->validate(false));
        $this->assertSame(
            '{"vendor_name":"socure","updated_at":"2025-03-11T09:42:11+00:00",'
            . '"update_at":"2025-03-11T09:42:11+00:00","kyc_verified":true,"kyc_type":"soft"}',
            $kyc->toJson()
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function timestampKeys(): array {
        return [
            'canonical updated_at' => ['updated_at'],
            'deprecated update_at' => ['update_at'],
        ];
    }

    /**
     * @dataProvider timestampKeys
     */
    public function testEitherNameInTheConstructorSendsBothKeys(string $key): void {
        $kyc = new KycDetails([$key => self::UPDATED_AT]);

        $json = json_decode($kyc->toJson(), true);
        $this->assertSame(['updated_at' => self::UPDATED_AT, 'update_at' => self::UPDATED_AT], $json);
    }

    /**
     * @dataProvider timestampKeys
     */
    public function testEitherNameAssignedSendsBothKeys(string $key): void {
        $kyc = new KycDetails();
        $kyc->$key = self::UPDATED_AT;

        $json = json_decode($kyc->toJson(), true);
        $this->assertSame(['updated_at' => self::UPDATED_AT, 'update_at' => self::UPDATED_AT], $json);
    }

    /**
     * @dataProvider timestampKeys
     */
    public function testEitherNameReadsTheSameValue(string $key): void {
        $kyc = new KycDetails([$key => self::UPDATED_AT]);

        $this->assertSame(self::UPDATED_AT, $kyc->updated_at);
        $this->assertSame(self::UPDATED_AT, $kyc->update_at);
    }

    public function testTheLastNameSetWinsForBoth(): void {
        $kyc = new KycDetails(['updated_at' => '2025-01-01T00:00:00+00:00']);
        $kyc->update_at = self::UPDATED_AT;

        $this->assertSame(self::UPDATED_AT, $kyc->updated_at);
        $this->assertSame(self::UPDATED_AT, $kyc->update_at);
        $this->assertSame(
            '{"updated_at":"2025-03-11T09:42:11+00:00","update_at":"2025-03-11T09:42:11+00:00"}',
            $kyc->toJson()
        );

        $kyc->updated_at = '2025-06-01T00:00:00+00:00';
        $this->assertSame('2025-06-01T00:00:00+00:00', $kyc->update_at);
    }

    public function testADateTimeIsSentAsIsoUnderBothKeys(): void {
        $kyc = new KycDetails();
        $kyc->updated_at = new \DateTimeImmutable(self::UPDATED_AT);

        $this->assertSame(self::UPDATED_AT, $kyc->update_at);
        $this->assertSame(
            '{"updated_at":"2025-03-11T09:42:11+00:00","update_at":"2025-03-11T09:42:11+00:00"}',
            $kyc->toJson()
        );
    }

    public function testUnsetSendsNeitherKey(): void {
        $kyc = new KycDetails(['vendor_name' => 'socure']);

        $this->assertNull($kyc->updated_at);
        $this->assertNull($kyc->update_at);
        $this->assertSame('{"vendor_name":"socure"}', $kyc->toJson());
    }

    public function testClearingEitherNameClearsBoth(): void {
        $kyc = new KycDetails(['vendor_name' => 'socure', 'updated_at' => self::UPDATED_AT]);
        $kyc->update_at = null;

        $this->assertNull($kyc->updated_at);
        $this->assertSame('{"vendor_name":"socure"}', $kyc->toJson());
    }

    public function testLegacyWireFormatAlsoSendsBothKeys(): void {
        Riskified::$legacy_wire_format = true;
        $kyc = new KycDetails(['update_at' => self::UPDATED_AT]);

        $this->assertSame(
            '{"updated_at":"2025-03-11T09:42:11+00:00","update_at":"2025-03-11T09:42:11+00:00"}',
            $kyc->toJson()
        );
    }

    public function testAnInvalidTimestampFailsValidation(): void {
        $kyc = new KycDetails(['updated_at' => 'not a date']);

        $this->expectException(\Riskified\OrderWebhook\Exception\MultiplePropertiesException::class);
        $kyc->validate(false);
    }

    public function testEveryFieldIsOptional(): void {
        $this->assertTrue((new KycDetails())->validate(true));
    }
}
