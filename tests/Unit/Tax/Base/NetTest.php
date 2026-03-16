<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Tax\Base;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Tax\Base\Gross;
use Nauta\Domain\Implementation\Tax\Base\Net;
use Nauta\Domain\Implementation\Tax\Base\VatValue;
use PHPUnit\Framework\TestCase;

final class NetTest extends TestCase
{
    public function testConstructAndGetAmount(): void
    {
        $amount = new Amount(100.00);
        $net = new Net($amount);

        $this->assertSame(100.00, $net->getAmountAsNumber());
    }

    public function testFromGrossAndVat(): void
    {
        $gross = new Gross(new Amount(123.00));
        $vat = new VatValue(new Amount(23.00));
        $net = Net::fromGrossAndVat($gross, $vat);

        $this->assertSame(100.00, $net->getAmountAsNumber());
    }

    public function testAddVatValue(): void
    {
        $net = new Net(new Amount(100.00));
        $vat = new VatValue(new Amount(23.00));
        $gross = $net->addVatValue($vat);

        $this->assertSame(123.00, $gross->getAmountAsNumber());
    }

    public function testAddVatValueWithDecimals(): void
    {
        $net = new Net(new Amount(100.00));
        $vat = new VatValue(new Amount(22.99));
        $gross = $net->addVatValue($vat);

        $this->assertSame(122.99, $gross->getAmountAsNumber());
    }

    public function testIsEqualToWithSameAmount(): void
    {
        $netA = new Net(new Amount(100.00));
        $netB = new Net(new Amount(100.00));

        $this->assertTrue($netA->isEqualTo($netB));
        $this->assertTrue($netB->isEqualTo($netA));
    }

    public function testIsEqualToWithDifferentAmount(): void
    {
        $netA = new Net(new Amount(100.00));
        $netB = new Net(new Amount(100.01));

        $this->assertFalse($netA->isEqualTo($netB));
        $this->assertFalse($netB->isEqualTo($netA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $net = new Net(new Amount(100.00));
        $gross = new Gross(new Amount(100.00));

        $this->assertFalse($net->isEqualTo($gross));
    }
}
