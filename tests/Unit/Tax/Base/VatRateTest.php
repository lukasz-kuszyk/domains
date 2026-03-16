<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Tax\Base;

use Nauta\Domain\Implementation\Tax\Base\VatRate;
use Nauta\Domain\Tests\Stub\RateStub;
use PHPUnit\Framework\TestCase;

final class VatRateTest extends TestCase
{
    public function testDelegatesToWrappedRate(): void
    {
        $rate = new RateStub(23.0);
        $vatRate = new VatRate($rate);

        $this->assertSame(23.0, $vatRate->getRateAsPercentage());
        $this->assertSame(0.23, $vatRate->getRateAsFraction());
        $this->assertSame($rate, $vatRate->getRate());
    }

    public function testIsEqualToWithSameRate(): void
    {
        $rate = new RateStub(23.0);
        $vatRateA = new VatRate($rate);
        $vatRateB = new VatRate(new RateStub(23.0));

        $this->assertTrue($vatRateA->isEqualTo($vatRateB));
        $this->assertTrue($vatRateB->isEqualTo($vatRateA));
    }

    public function testIsEqualToWithDifferentRate(): void
    {
        $vatRateA = new VatRate(new RateStub(23.0));
        $vatRateB = new VatRate(new RateStub(8.0));

        $this->assertFalse($vatRateA->isEqualTo($vatRateB));
        $this->assertFalse($vatRateB->isEqualTo($vatRateA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $vatRate = new VatRate(new RateStub(23.0));
        $rate = new RateStub(23.0);

        $this->assertFalse($vatRate->isEqualTo($rate));
    }
}
