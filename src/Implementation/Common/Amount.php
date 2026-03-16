<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Common;

use Nauta\Domain\Contracts\Common\IsAmount;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

final readonly class Amount implements IsAmount
{
    public function __construct(
        private float|int $amount,
    ) {
    }

    public function getAmount(): IsAmount
    {
        return new self($this->amount);
    }

    public function getAmountAsNumber(): float|int
    {
        return $this->amount;
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->amount === $other->amount;
    }
}
