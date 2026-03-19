<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Common;

use InvalidArgumentException;
use Nauta\Domain\Implementation\Base\Percentage;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Nauta\Domain\Implementation\Tax\Common\Gross;
use Nauta\Domain\Implementation\Tax\Common\Net;
use Nauta\Domain\Implementation\Tax\Common\VatRate;
use Nauta\Domain\Implementation\Tax\Common\VatValue;
use PHPUnit\Framework\TestCase;

final class VatValueTest extends TestCase
{
    private const int SCALE = 2;

    public function testConstructAndAmountAsNumericString(): void
    {
        $amount = TaxAmount::create(23.00, self::SCALE);
        $vat = new VatValue($amount);

        $this->assertSame('23.00', $vat->toAmountAsNumericString());
        $this->assertSame('23.00', $vat->amount()->toAmountAsNumericString());
    }

    public function testFromNetAndRate(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $vat = VatValue::fromNetAndRate($net, $rate);

        $this->assertSame('23.00', $vat->toAmountAsNumericString());
    }

    public function testFromNetAndRateRoundsToTwoDecimals(): void
    {
        $net = new Net(TaxAmount::create(100.33, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $vat = VatValue::fromNetAndRate($net, $rate);

        // 100.33 * 0.23 = 23.0759 -> rounds to 23.08
        $this->assertSame('23.08', $vat->toAmountAsNumericString());
    }

    public function testFromGrossAndRate(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $vat = VatValue::fromGrossAndRate($gross, $rate);

        // VAT = gross * rate / (1 + rate) = 123 * 0.23 / 1.23 = 23.00
        $this->assertSame('23.00', $vat->toAmountAsNumericString());
    }

    public function testFromGrossAndRateWithDecimals(): void
    {
        $gross = new Gross(TaxAmount::create(122.99, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $vat = VatValue::fromGrossAndRate($gross, $rate);

        // VAT = 122.99 * 0.23 / 1.23 ≈ 23.00 (rounded)
        $this->assertSame('23.00', $vat->toAmountAsNumericString());
    }

    public function testEqualsWithSameAmount(): void
    {
        $vatA = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $vatB = new VatValue(TaxAmount::create(23.00, self::SCALE));

        $this->assertTrue($vatA->equals($vatB));
        $this->assertTrue($vatB->equals($vatA));
    }

    public function testEqualsWithDifferentAmount(): void
    {
        $vatA = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $vatB = new VatValue(TaxAmount::create(23.01, self::SCALE));

        $this->assertFalse($vatA->equals($vatB));
        $this->assertFalse($vatB->equals($vatA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $vat = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $amount = TaxAmount::create(23.00, self::SCALE);

        $this->assertFalse($vat->equals($amount));
    }

    public function testFromGrossAndRateThrowsOnInvalidRate(): void
    {
        $gross = new Gross(TaxAmount::create(100.00, self::SCALE));
        $rate = VatRate::fromPercentage(Percentage::fromDecimal('-1')); // -100% causes division by zero

        $this->expectException(InvalidArgumentException::class);

        VatValue::fromGrossAndRate($gross, $rate);
    }
}
