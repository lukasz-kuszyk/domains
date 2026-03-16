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

final class GrossVatQuotaTest extends TestCase
{
    public function testFromGrossAndRate(): void
    {
        $gross = new Gross(new Amount(123.00));
        $rate = new VatRate(new RateStub(23.0));
        $quota = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertSame(123.00, $quota->getGross()->getAmountAsNumber());
        $this->assertSame(100.00, $quota->getNet()->getAmountAsNumber());
        $this->assertSame(23.00, $quota->getVatValue()->getAmountAsNumber());
        $this->assertSame(23.0, $quota->getVatRate()->getRateAsPercentage());
    }

    public function testFromGrossAndRateWithDecimals(): void
    {
        $gross = new Gross(new Amount(122.99));
        $rate = new VatRate(new RateStub(23.0));
        $quota = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertSame(122.99, $quota->getGross()->getAmountAsNumber());
        $this->assertSame(99.99, $quota->getNet()->getAmountAsNumber());
        $this->assertSame(23.00, $quota->getVatValue()->getAmountAsNumber());
    }

    public function testIsEqualToWithSameValues(): void
    {
        $gross = new Gross(new Amount(123.00));
        $rate = new VatRate(new RateStub(23.0));
        $quotaA = GrossVatQuota::fromGrossAndRate($gross, $rate);
        $quotaB = GrossVatQuota::fromGrossAndRate($gross, $rate);

        $this->assertTrue($quotaA->isEqualTo($quotaB));
        $this->assertTrue($quotaB->isEqualTo($quotaA));
    }

    public function testIsEqualToWithDifferentValues(): void
    {
        $quotaA = GrossVatQuota::fromGrossAndRate(
            new Gross(new Amount(123.00)),
            new VatRate(new RateStub(23.0))
        );
        $quotaB = GrossVatQuota::fromGrossAndRate(
            new Gross(new Amount(124.00)),
            new VatRate(new RateStub(23.0))
        );

        $this->assertFalse($quotaA->isEqualTo($quotaB));
        $this->assertFalse($quotaB->isEqualTo($quotaA));
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $gross = new Gross(new Amount(123.00));
        $rate = new VatRate(new RateStub(23.0));
        $grossQuota = GrossVatQuota::fromGrossAndRate($gross, $rate);
        $netQuota = NetVatQuota::fromNetAndRate(
            new Net(new Amount(100.00)),
            $rate
        );

        $this->assertFalse($grossQuota->isEqualTo($netQuota));
    }
}
