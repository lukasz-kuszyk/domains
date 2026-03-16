<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Stub;

use Nauta\Domain\Contracts\Common\IsRate;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

final class RateStub implements IsRate
{
    public function __construct(
        private float $percentage,
    ) {
    }

    public function getRate(): IsRate
    {
        return $this;
    }

    public function getRateAsPercentage(): float
    {
        return $this->percentage;
    }

    public function getRateAsFraction(): float
    {
        return $this->percentage / 100;
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->percentage === $other->percentage;
    }
}
