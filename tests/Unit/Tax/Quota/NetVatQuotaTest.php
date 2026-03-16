<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Tax\Quota;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Tax\Base\Gross;
use Nauta\Domain\Implementation\Tax\Base\Net;
use Nauta\Domain\Implementation\Tax\Base\VatRate;
use Nauta\Domain\Implementation\Tax\Quota\GrossVatQuota;
use Nauta\Domain\Implementation\Tax\Quota\NetVatQuota;
use Nauta\Domain\Tests\Stub\RateStub;
use PHPUnit\Framework\TestCase;

final class NetVatQuotaTest extends TestCase
{
    public function testFromNetAndRate(): void
    {
        $net = new Net(new Amount(100.00));
        $rate = new VatRate(new RateStub(23.0));
        $quota = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertSame(123.00, $quota->getGross()->getAmountAsNumber());
        $this->assertSame(100.00, $quota->getNet()->getAmountAsNumber());
        $this->assertSame(23.00, $quota->getVatValue()->getAmountAsNumber());
        $this->assertSame(23.0, $quota->getVatRate()->getRateAsPercentage());
    }

    public function testFromNetAndRateWithDecimals(): void
    {
        $net = new Net(new Amount(100.33));
        $rate = new VatRate(new RateStub(23.0));
        $quota = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertSame(123.41, $quota->getGross()->getAmountAsNumber());
        $this->assertSame(100.33, $quota->getNet()->getAmountAsNumber());
        $this->assertSame(23.08, $quota->getVatValue()->getAmountAsNumber());
    }

    public function testIsEqualToWithSameValues(): void
    {
        $net = new Net(new Amount(100.00));
        $rate = new VatRate(new RateStub(23.0));
        $quotaA = NetVatQuota::fromNetAndRate($net, $rate);
        $quotaB = NetVatQuota::fromNetAndRate($net, $rate);

        $this->assertTrue($quotaA->isEqualTo($quotaB));
        $this->assertTrue($quotaB->isEqualTo($quotaA));
    }

    public function testIsEqualToWithDifferentValues(): void
    {
        $quotaA = NetVatQuota::fromNetAndRate(
            new Net(new Amount(100.00)),
            new VatRate(new RateStub(23.0))
        );
        $quotaB = NetVatQuota::fromNetAndRate(
            new Net(new Amount(101.00)),
            new VatRate(new RateStub(23.0))
        );

        $this->assertFalse($quotaA->isEqualTo($quotaB));
        $this->assertFalse($quotaB->isEqualTo($quotaA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $net = new Net(new Amount(100.00));
        $rate = new VatRate(new RateStub(23.0));
        $netQuota = NetVatQuota::fromNetAndRate($net, $rate);
        $grossQuota = GrossVatQuota::fromGrossAndRate(
            new Gross(new Amount(123.00)),
            $rate
        );

        $this->assertFalse($netQuota->isEqualTo($grossQuota));
    }

    public function testGrossVatQuotaAndNetVatQuotaProduceSameValuesForEquivalentInput(): void
    {
        $net = new Net(new Amount(100.00));
        $rate = new VatRate(new RateStub(23.0));
        $netQuota = NetVatQuota::fromNetAndRate($net, $rate);
        $grossQuota = GrossVatQuota::fromGrossAndRate(
            new Gross(new Amount(123.00)),
            $rate
        );

        $this->assertSame($grossQuota->getGross()->getAmountAsNumber(), $netQuota->getGross()->getAmountAsNumber());
        $this->assertSame($grossQuota->getNet()->getAmountAsNumber(), $netQuota->getNet()->getAmountAsNumber());
        $this->assertSame($grossQuota->getVatValue()->getAmountAsNumber(), $netQuota->getVatValue()->getAmountAsNumber());
    }
}
