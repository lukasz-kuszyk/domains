<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Base;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Common\IsAmount;
use Nauta\Domain\Contracts\Common\IsAmountWhole;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Base\IsCurrency;
use Nauta\Domain\Contracts\Monetary\Base\IsMoney;
use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Common\AmountWhole;

final readonly class Money implements IsMoney
{
    private const int DEFAULT_DECIMAL_PLACES = 2;

    public function __construct(
        private IsAmountWhole $minorAmount,
        private IsCurrency $currency,
    ) {
    }

    public static function fromMinorUnits(int $minorUnits, IsCurrency $currency): self
    {
        return new self(new AmountWhole($minorUnits), $currency);
    }

    public static function fromMajorUnits(float|int $majorUnits, IsCurrency $currency): self
    {
        try {
            $minor = BigDecimal::of((string) $majorUnits)
                ->multipliedBy(10 ** self::DEFAULT_DECIMAL_PLACES)
                ->toScale(0, RoundingMode::HalfUp)
                ->toInt();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new self(new AmountWhole($minor), $currency);
    }

    public function getAmount(): IsAmount
    {
        try {
            $major = BigDecimal::of((string) $this->minorAmount->getAmountAsNumber())
                ->dividedBy(10 ** self::DEFAULT_DECIMAL_PLACES, self::DEFAULT_DECIMAL_PLACES, RoundingMode::HalfUp)
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new Amount($major);
    }

    public function getAmountAsNumber(): float|int
    {
        return $this->getAmount()->getAmountAsNumber();
    }

    public function getCurrency(): IsCurrency
    {
        return $this->currency->getCurrency();
    }

    public function getCurrencyIsoCode(): string
    {
        return $this->currency->getCurrencyIsoCode();
    }

    public function getMoney(): IsMoney
    {
        return new self($this->minorAmount->getAmount(), $this->currency->getCurrency());
    }

    public function getMinorAmount(): IsAmountWhole
    {
        return $this->minorAmount->getAmount();
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $this->minorAmount->isEqualTo($other->minorAmount)
            && $this->currency->isEqualTo($other->currency);
    }
}
