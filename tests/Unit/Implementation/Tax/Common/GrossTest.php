<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Common;

use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Nauta\Domain\Implementation\Tax\Common\Gross;
use Nauta\Domain\Implementation\Tax\Common\Net;
use Nauta\Domain\Implementation\Tax\Common\VatValue;
use PHPUnit\Framework\TestCase;

final class GrossTest extends TestCase
{
    private const int SCALE = 2;

    public function testConstructAndAmountAsNumericString(): void
    {
        $amount = TaxAmount::create(123.45, self::SCALE);
        $gross = new Gross($amount);

        $this->assertSame('123.45', $gross->toAmountAsNumericString());
    }

    public function testFromNetAndVatValue(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $vat = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $gross = Gross::fromNetAndVatValue($net, $vat);

        $this->assertSame('123.00', $gross->toAmountAsNumericString());
    }

    public function testSubtractVatValue(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $vat = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $net = $gross->subtractVatValue($vat);

        $this->assertSame('100.00', $net->toAmountAsNumericString());
    }

    public function testSubtractVatValueWithDecimals(): void
    {
        $gross = new Gross(TaxAmount::create(122.99, self::SCALE));
        $vat = new VatValue(TaxAmount::create(22.99, self::SCALE));
        $net = $gross->subtractVatValue($vat);

        $this->assertSame('100.00', $net->toAmountAsNumericString());
    }

    public function testEqualsWithSameAmount(): void
    {
        $grossA = new Gross(TaxAmount::create(100.00, self::SCALE));
        $grossB = new Gross(TaxAmount::create(100.00, self::SCALE));

        $this->assertTrue($grossA->equals($grossB));
        $this->assertTrue($grossB->equals($grossA));
    }

    public function testEqualsWithDifferentAmount(): void
    {
        $grossA = new Gross(TaxAmount::create(100.00, self::SCALE));
        $grossB = new Gross(TaxAmount::create(100.01, self::SCALE));

        $this->assertFalse($grossA->equals($grossB));
        $this->assertFalse($grossB->equals($grossA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $gross = new Gross(TaxAmount::create(100.00, self::SCALE));
        $net = new Net(TaxAmount::create(100.00, self::SCALE));

        $this->assertFalse($gross->equals($net));
    }
}
