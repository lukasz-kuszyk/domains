<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Tax\Base;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Tax\Base\Gross;
use Nauta\Domain\Implementation\Tax\Base\Net;
use Nauta\Domain\Implementation\Tax\Base\VatRate;
use Nauta\Domain\Implementation\Tax\Base\VatValue;
use Nauta\Domain\Tests\Stub\RateStub;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use const INF;

final class VatValueTest extends TestCase
{
    public function testConstructAndGetAmount(): void
    {
        $amount = new Amount(23.00);
        $vat = new VatValue($amount);

        $this->assertSame(23.00, $vat->getAmountAsNumber());
        $this->assertSame(23.00, $vat->getAmount()->getAmountAsNumber());
    }

    public function testFromNetAndRate(): void
    {
        $net = new Net(new Amount(100.00));
        $rate = new VatRate(new RateStub(23.0));
        $vat = VatValue::fromNetAndRate($net, $rate);

        $this->assertSame(23.00, $vat->getAmountAsNumber());
    }

    public function testFromNetAndRateRoundsToTwoDecimals(): void
    {
        $net = new Net(new Amount(100.33));
        $rate = new VatRate(new RateStub(23.0));
        $vat = VatValue::fromNetAndRate($net, $rate);

        // 100.33 * 0.23 = 23.0759 -> rounds to 23.08
        $this->assertSame(23.08, $vat->getAmountAsNumber());
    }

    public function testFromGrossAndRate(): void
    {
        $gross = new Gross(new Amount(123.00));
        $rate = new VatRate(new RateStub(23.0));
        $vat = VatValue::fromGrossAndRate($gross, $rate);

        // VAT = gross * rate / (1 + rate) = 123 * 0.23 / 1.23 = 23.00
        $this->assertSame(23.00, $vat->getAmountAsNumber());
    }

    public function testFromGrossAndRateWithDecimals(): void
    {
        $gross = new Gross(new Amount(122.99));
        $rate = new VatRate(new RateStub(23.0));
        $vat = VatValue::fromGrossAndRate($gross, $rate);

        // VAT = 122.99 * 0.23 / 1.23 ≈ 23.00 (rounded)
        $this->assertSame(23.00, $vat->getAmountAsNumber());
    }

    public function testIsEqualToWithSameAmount(): void
    {
        $vatA = new VatValue(new Amount(23.00));
        $vatB = new VatValue(new Amount(23.00));

        $this->assertTrue($vatA->isEqualTo($vatB));
        $this->assertTrue($vatB->isEqualTo($vatA));
    }

    public function testIsEqualToWithDifferentAmount(): void
    {
        $vatA = new VatValue(new Amount(23.00));
        $vatB = new VatValue(new Amount(23.01));

        $this->assertFalse($vatA->isEqualTo($vatB));
        $this->assertFalse($vatB->isEqualTo($vatA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $vat = new VatValue(new Amount(23.00));
        $amount = new Amount(23.00);

        $this->assertFalse($vat->isEqualTo($amount));
    }

    public function testFromGrossAndRateThrowsOnInvalidRate(): void
    {
        $gross = new Gross(new Amount(100.00));
        $rate = new VatRate(new RateStub(-100.0)); // -100% causes division by zero

        $this->expectException(InvalidArgumentException::class);

        VatValue::fromGrossAndRate($gross, $rate);
    }

    public function testFromNetAndRateThrowsOnInvalidInput(): void
    {
        $net = new Net(new Amount(INF));
        $rate = new VatRate(new RateStub(23.0));

        $this->expectException(InvalidArgumentException::class);

        VatValue::fromNetAndRate($net, $rate);
    }
}
