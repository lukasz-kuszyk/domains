<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Operation;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Base\IsCurrency;
use Nauta\Domain\Contracts\Monetary\Base\IsMoney;
use Nauta\Domain\Contracts\Monetary\Operation\IsBuyMoneyExchangeOperation;
use Nauta\Domain\Contracts\Monetary\Rate\IsBuyRate;
use Nauta\Domain\Implementation\Monetary\Base\Money;

final readonly class BuyMoneyExchangeOperation implements IsBuyMoneyExchangeOperation
{
    private const int DECIMAL_PLACES = 2;

    public function __construct(
        private IsMoney $sourceMoney,
        private IsCurrency $targetCurrency,
        private IsBuyRate $buyRate,
    ) {
    }

    public function getOperation(): IsBuyMoneyExchangeOperation
    {
        return new self(
            $this->sourceMoney->getMoney(),
            $this->targetCurrency->getCurrency(),
            $this->buyRate->getRate(),
        );
    }

    public function getSourceMoney(): IsMoney
    {
        return $this->sourceMoney->getMoney();
    }

    public function getTargetCurrency(): IsCurrency
    {
        return $this->targetCurrency->getCurrency();
    }

    public function getBuyRate(): IsBuyRate
    {
        return $this->buyRate->getRate();
    }

    public function getResult(): IsMoney
    {
        try {
            $resultAmount = BigDecimal::of((string) $this->sourceMoney->getAmountAsNumber())
                ->multipliedBy((string) $this->buyRate->getRateAsFraction())
                ->toScale(self::DECIMAL_PLACES, RoundingMode::HalfUp)
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return Money::fromMajorUnits($resultAmount, $this->targetCurrency);
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $this->sourceMoney->isEqualTo($other->sourceMoney)
            && $this->targetCurrency->isEqualTo($other->targetCurrency)
            && $this->buyRate->isEqualTo($other->buyRate);
    }
}
