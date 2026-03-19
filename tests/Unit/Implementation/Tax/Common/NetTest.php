<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Common;

use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Nauta\Domain\Implementation\Tax\Common\Gross;
use Nauta\Domain\Implementation\Tax\Common\Net;
use Nauta\Domain\Implementation\Tax\Common\VatValue;
use PHPUnit\Framework\TestCase;

final class NetTest extends TestCase
{
    private const int SCALE = 2;

    public function testConstructAndAmountAsNumericString(): void
    {
        $amount = TaxAmount::create(100.00, self::SCALE);
        $net = new Net($amount);

        $this->assertSame('100.00', $net->toAmountAsNumericString());
    }

    public function testFromGrossAndVat(): void
    {
        $gross = new Gross(TaxAmount::create(123.00, self::SCALE));
        $vat = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $net = Net::fromGrossAndVat($gross, $vat);

        $this->assertSame('100.00', $net->toAmountAsNumericString());
    }

    public function testAddVatValue(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $vat = new VatValue(TaxAmount::create(23.00, self::SCALE));
        $gross = $net->addVatValue($vat);

        $this->assertSame('123.00', $gross->toAmountAsNumericString());
    }

    public function testAddVatValueWithDecimals(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $vat = new VatValue(TaxAmount::create(22.99, self::SCALE));
        $gross = $net->addVatValue($vat);

        $this->assertSame('122.99', $gross->toAmountAsNumericString());
    }

    public function testEqualsWithSameAmount(): void
    {
        $netA = new Net(TaxAmount::create(100.00, self::SCALE));
        $netB = new Net(TaxAmount::create(100.00, self::SCALE));

        $this->assertTrue($netA->equals($netB));
        $this->assertTrue($netB->equals($netA));
    }

    public function testEqualsWithDifferentAmount(): void
    {
        $netA = new Net(TaxAmount::create(100.00, self::SCALE));
        $netB = new Net(TaxAmount::create(100.01, self::SCALE));

        $this->assertFalse($netA->equals($netB));
        $this->assertFalse($netB->equals($netA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $net = new Net(TaxAmount::create(100.00, self::SCALE));
        $gross = new Gross(TaxAmount::create(100.00, self::SCALE));

        $this->assertFalse($net->equals($gross));
    }
}
