<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Quota;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Common\IsGross;
use Nauta\Domain\Contracts\Tax\Common\IsNet;
use Nauta\Domain\Contracts\Tax\Common\IsVatRate;
use Nauta\Domain\Contracts\Tax\Common\IsVatValue;
use Nauta\Domain\Contracts\Tax\Quota\IsTaxableQuota;
use Nauta\Domain\Implementation\Tax\Common\Net;
use Nauta\Domain\Implementation\Tax\Common\VatValue;
use Override;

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
            gross: $gross->gross(),
            net: $net,
            vatRate: $vatRate->vatRate(),
            vatValue: $vatValue,
        );
    }

    #[Override]
    public function gross(): IsGross
    {
        return $this->gross->gross();
    }

    #[Override]
    public function net(): IsNet
    {
        return $this->net->net();
    }

    #[Override]
    public function vatRate(): IsVatRate
    {
        return $this->vatRate->vatRate();
    }

    #[Override]
    public function vatValue(): IsVatValue
    {
        return $this->vatValue->vatValue();
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $other->gross->equals($this->gross)
            && $other->net->equals($this->net)
            && $other->vatRate->equals($this->vatRate)
            && $other->vatValue->equals($this->vatValue);
    }
}
