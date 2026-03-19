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

final class GrossVatQuotaTest extends TestCase
{
    private const int SCALE = 2;

    public function testFromGrossAndRate(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quota = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertSame('123.00', $quota->gross()->toAmountAsNumericString());
        $this->assertSame('100.00', $quota->net()->toAmountAsNumericString());
        $this->assertSame('23.00', $quota->vatValue()->toAmountAsNumericString());
        $this->assertSame('0.23', $quota->vatRate()->toPercentageAsDecimalString());
    }

    public function testFromGrossAndRateWithDecimals(): void
    {
        $gross = new Gross(TaxAmount::create(122.99, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quota = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertSame('122.99', $quota->gross()->toAmountAsNumericString());
        $this->assertSame('99.99', $quota->net()->toAmountAsNumericString());
        $this->assertSame('23.00', $quota->vatValue()->toAmountAsNumericString());
    }

    public function testEqualsWithSameValues(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $quotaA = GrossVatQuota::fromGrossAndRate($gross, $rate);
        $quotaB = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertTrue($quotaA->equals($quotaB));
        $this->assertTrue($quotaB->equals($quotaA));
    }

    public function testEqualsWithDifferentValues(): void
    {
        $quotaA = GrossVatQuota::fromGrossAndRate(
            new Gross(TaxAmount::create(123.00, self::SCALE)),
            VatRate::fromPercentage(Percentage::fromDecimal('0.23'))
        );
        $quotaB = GrossVatQuota::fromGrossAndRate(
            new Gross(TaxAmount::create(124.00, self::SCALE)),
            VatRate::fromPercentage(Percentage::fromDecimal('0.23'))
        );

        $this->assertFalse($quotaA->equals($quotaB));
        $this->assertFalse($quotaB->equals($quotaA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $grossQuota = GrossVatQuota::fromGrossAndRate($gross, $rate);
        $netQuota = NetVatQuota::fromNetAndRate(
            new Net(TaxAmount::create(100.00, self::SCALE)),
            $rate
        );

        $this->assertFalse($grossQuota->equals($netQuota));
    }
}
