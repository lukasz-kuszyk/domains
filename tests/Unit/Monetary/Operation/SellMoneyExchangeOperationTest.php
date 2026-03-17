<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Operation;

use Nauta\Domain\Implementation\Monetary\Base\Currency;
use Nauta\Domain\Implementation\Monetary\Base\Money;
use Nauta\Domain\Implementation\Monetary\Operation\SellMoneyExchangeOperation;
use Nauta\Domain\Implementation\Monetary\Rate\SellRate;
use PHPUnit\Framework\TestCase;

final class SellMoneyExchangeOperationTest extends TestCase
{
    public function testGetResultExchangesAtSellRate(): void
    {
        $sourceMoney = Money::fromMajorUnits(100.00, new Currency('EUR'));
        $targetCurrency = new Currency('USD');
        $sellRate = new SellRate(1.12);

        $operation = new SellMoneyExchangeOperation($sourceMoney, $targetCurrency, $sellRate);
        $result = $operation->getResult();

        $this->assertSame(112.0, $result->getAmountAsNumber());
        $this->assertSame('USD', $result->getCurrencyIsoCode());
    }

    public function testGetSourceMoneyReturnsSource(): void
    {
        $sourceMoney = Money::fromMajorUnits(50.00, new Currency('EUR'));
        $operation = new SellMoneyExchangeOperation(
            $sourceMoney,
            new Currency('USD'),
            new SellRate(1.10),
        );

        $this->assertSame(50.0, $operation->getSourceMoney()->getAmountAsNumber());
        $this->assertSame('EUR', $operation->getSourceMoney()->getCurrencyIsoCode());
    }

    public function testGetTargetCurrencyReturnsTarget(): void
    {
        $operation = new SellMoneyExchangeOperation(
            Money::fromMajorUnits(10.00, new Currency('EUR')),
            new Currency('GBP'),
            new SellRate(0.85),
        );

        $this->assertSame('GBP', $operation->getTargetCurrency()->getCurrencyIsoCode());
    }

    public function testGetSellRateReturnsRate(): void
    {
        $sellRate = new SellRate(1.25);
        $operation = new SellMoneyExchangeOperation(
            Money::fromMajorUnits(1.00, new Currency('EUR')),
            new Currency('USD'),
            $sellRate,
        );

        $this->assertSame(1.25, $operation->getSellRate()->getRateAsFraction());
    }

    public function testIsEqualToWithSameParameters(): void
    {
        $source = Money::fromMajorUnits(100, new Currency('EUR'));
        $target = new Currency('USD');
        $rate = new SellRate(1.12);

        $a = new SellMoneyExchangeOperation($source, $target, $rate);
        $b = new SellMoneyExchangeOperation($source, $target, $rate);

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }
}
