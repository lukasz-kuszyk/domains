<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Common;

use Nauta\Domain\Implementation\Base\Percentage;
use Nauta\Domain\Implementation\Tax\Common\VatRate;
use PHPUnit\Framework\TestCase;

final class VatRateTest extends TestCase
{
    public function testDelegatesToWrappedPercentage(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $vatRate = VatRate::fromPercentage($percentage);

        $this->assertSame('0.23', $vatRate->toPercentageAsDecimalString());
        $this->assertSame($percentage->toPercentageAsDecimalString(), $vatRate->percentage()->toPercentageAsDecimalString());
    }

    public function testEqualsWithSameRate(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $vatRateA = VatRate::fromPercentage($percentage);
        $vatRateB = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));

        $this->assertTrue($vatRateA->equals($vatRateB));
        $this->assertTrue($vatRateB->equals($vatRateA));
    }

    public function testEqualsWithDifferentRate(): void
    {
        $vatRateA = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $vatRateB = VatRate::fromPercentage(Percentage::fromDecimal('0.08'));

        $this->assertFalse($vatRateA->equals($vatRateB));
        $this->assertFalse($vatRateB->equals($vatRateA));
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $vatRate = VatRate::fromPercentage(Percentage::fromDecimal('0.23'));
        $percentage = Percentage::fromDecimal('0.23');

        $this->assertFalse($vatRate->equals($percentage));
    }
}
