<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Tax\Base;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Tax\Base\Gross;
use Nauta\Domain\Implementation\Tax\Base\Net;
use Nauta\Domain\Implementation\Tax\Base\VatValue;
use PHPUnit\Framework\TestCase;

final class GrossTest extends TestCase
{
    public function testConstructAndGetAmount(): void
    {
        $amount = new Amount(123.45);
        $gross = new Gross($amount);

        $this->assertSame(123.45, $gross->getAmountAsNumber());
    }

    public function testFromNetAndVat(): void
    {
        $net = new Net(new Amount(100.00));
        $vat = new VatValue(new Amount(23.00));
        $gross = Gross::fromNetAndVat($net, $vat);

        $this->assertSame(123.00, $gross->getAmountAsNumber());
    }

    public function testSubtractVatValue(): void
    {
        $gross = new Gross(new Amount(123.00));
        $vat = new VatValue(new Amount(23.00));
        $net = $gross->subtractVatValue($vat);

        $this->assertSame(100.00, $net->getAmountAsNumber());
    }

    public function testSubtractVatValueWithDecimals(): void
    {
        $gross = new Gross(new Amount(122.99));
        $vat = new VatValue(new Amount(22.99));
        $net = $gross->subtractVatValue($vat);

        $this->assertSame(100.00, $net->getAmountAsNumber());
    }

    public function testIsEqualToWithSameAmount(): void
    {
        $grossA = new Gross(new Amount(100.00));
        $grossB = new Gross(new Amount(100.00));

        $this->assertTrue($grossA->isEqualTo($grossB));
        $this->assertTrue($grossB->isEqualTo($grossA));
    }

    public function testIsEqualToWithDifferentAmount(): void
    {
        $grossA = new Gross(new Amount(100.00));
        $grossB = new Gross(new Amount(100.01));

        $this->assertFalse($grossA->isEqualTo($grossB));
        $this->assertFalse($grossB->isEqualTo($grossA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $gross = new Gross(new Amount(100.00));
        $net = new Net(new Amount(100.00));

        $this->assertFalse($gross->isEqualTo($net));
    }
}
