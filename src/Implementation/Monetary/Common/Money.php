<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Common;

use Brick\Math\Exception\MathException;
use Brick\Money\Exception\MoneyException;
use Brick\Money\Money as BigMoney;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Base\IsMonetaryAmount;
use Nauta\Domain\Contracts\Monetary\Common\IsCurrency;
use Nauta\Domain\Contracts\Monetary\Common\IsMoney;
use Override;

final readonly class Money implements IsMoney
{
    private function __construct(
        private BigMoney $money,
        private IsCurrency $currency,
    ) {
    }

    public static function fromMinorAmountAndCurrencyIsoCode(
        float|int|string $minorAmount,
        string $currencyIsoCode,
    ): self {
        try {
            $currency = Currency::fromCurrencyIsoCode($currencyIsoCode);
            $money = BigMoney::ofMinor(
                minorAmount: (string) $minorAmount,
                currency: $currency->toCurrencyAsIsoCodeString(),
            );
        } catch (MathException|InvalidArgumentException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }

        return new self(
            $money,
            $currency,
        );
    }

    #[Override]
    public function amount(): IsMonetaryAmount
    {
        return new self(
            $this->money,
            $this->currency,
        );
    }

    #[Override]
    public function toAmountAsNumericString(): string
    {
        return $this->money->getAmount()->toString();
    }

    #[Override]
    public function toAmountAsMinorUnitString(): string
    {
        return $this->money->getMinorAmount()->toString();
    }

    #[Override]
    public function toAmountAsMinorUnitInt(): int
    {
        return $this->money->getMinorAmount()->toInt();
    }

    #[Override]
    public function currency(): IsCurrency
    {
        return $this->currency->currency();
    }

    #[Override]
    public function scaled(): IsScaled
    {
        return $this->amount();
    }

    #[Override]
    public function toScaledAsString(): string
    {
        return (string) $this->toScaledAsInt();
    }

    #[Override]
    public function toScaledAsInt(): int
    {
        return $this->money->getAmount()->getScale();
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        try {
            return $other instanceof self
                && $other->money->isEqualTo($this->money);
        } catch (MathException|MoneyException $exception) {
            return false;
        }
    }
}
