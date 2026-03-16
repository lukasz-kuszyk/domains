<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Base;

use Nauta\Domain\Contracts\Common\IsRate;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsVatRate;

final readonly class VatRate implements IsVatRate
{
    public function __construct(
        private IsRate $rate,
    ) {
    }

    public function getRate(): IsRate
    {
        return $this->rate->getRate();
    }

    public function getRateAsPercentage(): float
    {
        return $this->rate->getRateAsPercentage();
    }

    public function getRateAsFraction(): float
    {
        return $this->rate->getRateAsFraction();
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->rate->isEqualTo($other->rate);
    }
}
