<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Rate;

use Nauta\Domain\Implementation\Monetary\Rate\BuyRate;
use Nauta\Domain\Implementation\Monetary\Rate\SellRate;
use PHPUnit\Framework\TestCase;

final class BuyRateTest extends TestCase
{
    public function testGetRateAsFraction(): void
    {
        $rate = new BuyRate(1.15);

        $this->assertSame(1.15, $rate->getRateAsFraction());
    }

    public function testGetRateReturnsNewInstance(): void
    {
        $rate = new BuyRate(1.15);
        $got = $rate->getRate();

        $this->assertSame(1.15, $got->getRateAsFraction());
        $this->assertNotSame($rate, $got);
    }

    public function testGetRateAsPercentageAndFraction(): void
    {
        $rate = new BuyRate(1.15);

        $this->assertSame(115.0, $rate->getRateAsPercentage());
        $this->assertSame(1.15, $rate->getRateAsFraction());
    }

    public function testIsEqualToWithSameRate(): void
    {
        $a = new BuyRate(1.15);
        $b = new BuyRate(1.15);

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }

    public function testIsEqualToWithDifferentRate(): void
    {
        $a = new BuyRate(1.15);
        $b = new BuyRate(1.20);

        $this->assertFalse($a->isEqualTo($b));
        $this->assertFalse($b->isEqualTo($a));
    }

    public function testIsEqualToWithSellRate(): void
    {
        $buyRate = new BuyRate(1.15);
        $sellRate = new SellRate(1.15);

        $this->assertFalse($buyRate->isEqualTo($sellRate));
    }
}
