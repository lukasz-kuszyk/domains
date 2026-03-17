<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Rate;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Rate\IsSellRate;

final readonly class SellRate implements IsSellRate
{
    private const int SCALE = 2;

    public function __construct(
        private float $rate,
    ) {
    }

    public function getRate(): IsSellRate
    {
        return new self($this->rate);
    }

    public function getRateAsPercentage(): float
    {
        try {
            return BigDecimal::fromFloatShortest($this->rate)
                ->multipliedBy(100)
                ->toScale(self::SCALE, RoundingMode::HalfUp)
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }
    }

    public function getRateAsFraction(): float
    {
        try {
            return BigDecimal::fromFloatShortest($this->rate)
                ->toScale(self::SCALE, RoundingMode::HalfUp)
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->rate === $other->rate;
    }
}
