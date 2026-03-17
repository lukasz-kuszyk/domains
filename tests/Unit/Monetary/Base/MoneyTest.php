<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Base;

use Nauta\Domain\Implementation\Monetary\Base\Currency;
use Nauta\Domain\Implementation\Monetary\Base\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function testFromMinorUnits(): void
    {
        $currency = new Currency('EUR');
        $money = Money::fromMinorUnits(1050, $currency);

        $this->assertSame(10.50, $money->getAmountAsNumber());
        $this->assertSame(1050, $money->getMinorAmount()->getAmountAsNumber());
        $this->assertSame('EUR', $money->getCurrencyIsoCode());
    }

    public function testFromMajorUnits(): void
    {
        $currency = new Currency('EUR');
        $money = Money::fromMajorUnits(10.50, $currency);

        $this->assertSame(10.50, $money->getAmountAsNumber());
        $this->assertSame(1050, $money->getMinorAmount()->getAmountAsNumber());
    }

    public function testGetAmountReturnsAmount(): void
    {
        $money = Money::fromMinorUnits(1234, new Currency('USD'));

        $this->assertSame(12.34, $money->getAmount()->getAmountAsNumber());
    }

    public function testGetCurrencyReturnsCurrency(): void
    {
        $currency = new Currency('GBP');
        $money = Money::fromMinorUnits(100, $currency);

        $this->assertSame('GBP', $money->getCurrency()->getCurrencyIsoCode());
    }

    public function testGetMoneyReturnsNewInstanceWithSameValues(): void
    {
        $money = Money::fromMinorUnits(500, new Currency('EUR'));
        $got = $money->getMoney();

        $this->assertSame(5.00, $got->getAmountAsNumber());
        $this->assertSame('EUR', $got->getCurrencyIsoCode());
        $this->assertNotSame($money, $got);
    }

    public function testIsEqualToWithSameAmountAndCurrency(): void
    {
        $currency = new Currency('EUR');
        $a = Money::fromMinorUnits(1000, $currency);
        $b = Money::fromMinorUnits(1000, $currency);

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }

    public function testIsEqualToWithDifferentAmount(): void
    {
        $currency = new Currency('EUR');
        $a = Money::fromMinorUnits(1000, $currency);
        $b = Money::fromMinorUnits(1001, $currency);

        $this->assertFalse($a->isEqualTo($b));
        $this->assertFalse($b->isEqualTo($a));
    }

    public function testIsEqualToWithDifferentCurrency(): void
    {
        $a = Money::fromMinorUnits(1000, new Currency('EUR'));
        $b = Money::fromMinorUnits(1000, new Currency('USD'));

        $this->assertFalse($a->isEqualTo($b));
        $this->assertFalse($b->isEqualTo($a));
    }
}
