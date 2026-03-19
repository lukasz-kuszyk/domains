<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Quota;

use Nauta\Domain\Implementation\Base\Percentage;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Nauta\Domain\Implementation\Tax\Common\Gross;
use Nauta\Domain\Implementation\Tax\Common\Net;
use Nauta\Domain\Implementation\Tax\Common\VatRate;
use Nauta\Domain\Implementation\Tax\Quota\GrossVatQuota;
use Nauta\Domain\Implementation\Tax\Quota\NetVatQuota;
use PHPUnit\Framework\TestCase;

final class NetVatQuotaTest extends TestCase
{
    private const int SCALE = 2;

    public function testFromNetAndRate(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quota = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertSame('123.00', $quota->gross()->toAmountAsNumericString());
        $this->assertSame('100.00', $quota->net()->toAmountAsNumericString());
        $this->assertSame('23.00', $quota->vatValue()->toAmountAsNumericString());
        $this->assertSame('0.23', $quota->vatRate()->toPercentageAsDecimalString());
    }

    public function testFromNetAndRateWithDecimals(): void
    {
        $net = new Net(TaxAmount::create(100.33, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quota = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertSame('123.41', $quota->gross()->toAmountAsNumericString());
        $this->assertSame('100.33', $quota->net()->toAmountAsNumericString());
        $this->assertSame('23.08', $quota->vatValue()->toAmountAsNumericString());
    }

    public function testEqualsWithSameValues(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quotaA = NetVatQuota::fromNetAndRate($net, $rate);
        $quotaB = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertTrue($quotaA->equals($quotaB));
        $this->assertTrue($quotaB->equals($quotaA));
    }

    public function testEqualsWithDifferentValues(): void
    {
        $quotaA = NetVatQuota::fromNetAndRate(
            new Net(TaxAmount::create(100.00, self::SCALE)),
            VatRate::fromPercentage(Percentage::fromDecimal('0.23'))
        );
        $quotaB = NetVatQuota::fromNetAndRate(
            new Net(TaxAmount::create(101.00, self::SCALE)),
            VatRate::fromPercentage(Percentage::fromDecimal('0.23'))
        );

        $this->assertFalse($quotaA->equals($quotaB));
        $this->assertFalse($quotaB->equals($quotaA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $netQuota = NetVatQuota::fromNetAndRate($net, $rate);
        $grossQuota = GrossVatQuota::fromGrossAndRate(
            new Gross(TaxAmount::create(123.00, self::SCALE)),
            $rate
        );

        $this->assertFalse($netQuota->equals($grossQuota));
    }

    public function testGrossVatQuotaAndNetVatQuotaProduceSameValuesForEquivalentInput(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $netQuota = NetVatQuota::fromNetAndRate($net, $rate);
        $grossQuota = GrossVatQuota::fromGrossAndRate(
            new Gross(TaxAmount::create(123.00, self::SCALE)),
            $rate
        );

        $this->assertSame($grossQuota->gross()->toAmountAsNumericString(), $netQuota->gross()->toAmountAsNumericString());
        $this->assertSame($grossQuota->net()->toAmountAsNumericString(), $netQuota->net()->toAmountAsNumericString());
        $this->assertSame($grossQuota->vatValue()->toAmountAsNumericString(), $netQuota->vatValue()->toAmountAsNumericString());
    }
}
