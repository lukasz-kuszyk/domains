<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Quota;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsGross;
use Nauta\Domain\Contracts\Tax\Base\IsNet;
use Nauta\Domain\Contracts\Tax\Base\IsVatRate;
use Nauta\Domain\Contracts\Tax\Base\IsVatValue;
use Nauta\Domain\Contracts\Tax\Quota\IsTaxableQuota;
use Nauta\Domain\Implementation\Tax\Base\Gross;
use Nauta\Domain\Implementation\Tax\Base\Net;
use Nauta\Domain\Implementation\Tax\Base\VatRate;
use Nauta\Domain\Implementation\Tax\Base\VatValue;

final readonly class GrossVatQuota implements IsTaxableQuota
{
    private function __construct(
        private IsGross $gross,
        private IsNet $net,
        private IsVatRate $vatRate,
        private IsVatValue $vatValue,
    ) {
    }

    public static function fromGrossAndRate(IsGross $gross, IsVatRate $vatRate): self
    {
        $vatValue = VatValue::fromGrossAndRate($gross, $vatRate);
        $net = Net::fromGrossAndVat($gross, $vatValue);

        return new self(
            gross: new Gross($gross),
            net: $net,
            vatRate: new VatRate($vatRate),
            vatValue: $vatValue,
        );
    }

    public function getGross(): IsGross
    {
        return $this->gross;
    }

    public function getNet(): IsNet
    {
        return $this->net;
    }

    public function getVatRate(): IsVatRate
    {
        return $this->vatRate;
    }

    public function getVatValue(): IsVatValue
    {
        return $this->vatValue;
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $other->gross->isEqualTo($this->gross)
            && $other->net->isEqualTo($this->net)
            && $other->vatRate->isEqualTo($this->vatRate)
            && $other->vatValue->isEqualTo($this->vatValue);
    }
}
