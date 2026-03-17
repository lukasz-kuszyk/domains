<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Rate;

use Nauta\Domain\Implementation\Monetary\Rate\BuyRate;
use Nauta\Domain\Implementation\Monetary\Rate\SellRate;
use PHPUnit\Framework\TestCase;

final class SellRateTest extends TestCase
{
    public function testGetRateAsFraction(): void
    {
        $rate = new SellRate(1.12);

        $this->assertSame(1.12, $rate->getRateAsFraction());
    }

    public function testGetRateReturnsNewInstance(): void
    {
        $rate = new SellRate(1.12);
        $got = $rate->getRate();

        $this->assertSame(1.12, $got->getRateAsFraction());
        $this->assertNotSame($rate, $got);
    }

    public function testGetRateAsPercentageAndFraction(): void
    {
        $rate = new SellRate(1.12);

        $this->assertSame(112.0, $rate->getRateAsPercentage());
        $this->assertSame(1.12, $rate->getRateAsFraction());
    }

    public function testIsEqualToWithSameRate(): void
    {
        $a = new SellRate(1.12);
        $b = new SellRate(1.12);

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }

    public function testIsEqualToWithDifferentRate(): void
    {
        $a = new SellRate(1.12);
        $b = new SellRate(1.15);

        $this->assertFalse($a->isEqualTo($b));
        $this->assertFalse($b->isEqualTo($a));
    }

    public function testIsEqualToWithBuyRate(): void
    {
        $sellRate = new SellRate(1.12);
        $buyRate = new BuyRate(1.12);

        $this->assertFalse($sellRate->isEqualTo($buyRate));
    }
}
