<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Operation;

use Nauta\Domain\Implementation\Monetary\Base\Currency;
use Nauta\Domain\Implementation\Monetary\Base\Money;
use Nauta\Domain\Implementation\Monetary\Operation\BuyMoneyExchangeOperation;
use Nauta\Domain\Implementation\Monetary\Rate\BuyRate;
use PHPUnit\Framework\TestCase;

final class BuyMoneyExchangeOperationTest extends TestCase
{
    public function testGetResultExchangesAtBuyRate(): void
    {
        $sourceMoney = Money::fromMajorUnits(100.00, new Currency('EUR'));
        $targetCurrency = new Currency('USD');
        $buyRate = new BuyRate(1.15);

        $operation = new BuyMoneyExchangeOperation($sourceMoney, $targetCurrency, $buyRate);
        $result = $operation->getResult();

        $this->assertSame(115.0, $result->getAmountAsNumber());
        $this->assertSame('USD', $result->getCurrencyIsoCode());
    }

    public function testGetSourceMoneyReturnsSource(): void
    {
        $sourceMoney = Money::fromMajorUnits(50.00, new Currency('EUR'));
        $operation = new BuyMoneyExchangeOperation(
            $sourceMoney,
            new Currency('USD'),
            new BuyRate(1.10),
        );

        $this->assertSame(50.0, $operation->getSourceMoney()->getAmountAsNumber());
        $this->assertSame('EUR', $operation->getSourceMoney()->getCurrencyIsoCode());
    }

    public function testGetTargetCurrencyReturnsTarget(): void
    {
        $operation = new BuyMoneyExchangeOperation(
            Money::fromMajorUnits(10.00, new Currency('EUR')),
            new Currency('GBP'),
            new BuyRate(0.85),
        );

        $this->assertSame('GBP', $operation->getTargetCurrency()->getCurrencyIsoCode());
    }

    public function testGetBuyRateReturnsRate(): void
    {
        $buyRate = new BuyRate(1.25);
        $operation = new BuyMoneyExchangeOperation(
            Money::fromMajorUnits(1.00, new Currency('EUR')),
            new Currency('USD'),
            $buyRate,
        );

        $this->assertSame(1.25, $operation->getBuyRate()->getRateAsFraction());
    }

    public function testIsEqualToWithSameParameters(): void
    {
        $source = Money::fromMajorUnits(100, new Currency('EUR'));
        $target = new Currency('USD');
        $rate = new BuyRate(1.15);

        $a = new BuyMoneyExchangeOperation($source, $target, $rate);
        $b = new BuyMoneyExchangeOperation($source, $target, $rate);

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }
}
