<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Common;

use Nauta\Domain\Contracts\Common\IsAmountWhole;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

final readonly class AmountWhole implements IsAmountWhole
{
    public function __construct(
        private int $amount,
    ) {
    }

    public function getAmount(): IsAmountWhole
    {
        return new self($this->amount);
    }

    public function getAmountAsNumber(): int
    {
        return $this->amount;
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->amount === $other->amount;
    }
}
