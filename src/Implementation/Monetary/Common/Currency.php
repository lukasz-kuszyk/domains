<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Common;

use Brick\Money\Currency as BigCurrency;
use Brick\Money\Exception\MoneyException;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Base\IsUnitOfMeasure;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Common\IsCurrency;
use Override;
use RuntimeException;

final readonly class Currency implements IsCurrency
{
    private function __construct(
        private BigCurrency $currency,
        private int $scale,
    ) {
    }

    public static function fromCurrencyIsoCode(
        string $currencyIsoCode,
    ): self {
        try {
            $currency = BigCurrency::of($currencyIsoCode);
        } catch (MoneyException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }

        return new self(
            $currency,
            $currency->getDefaultFractionDigits(),
        );
    }

    #[Override]
    public function currency(): IsCurrency
    {
        return new self(
            $this->currency,
            $this->scale,
        );
    }

    #[Override]
    public function toCurrencyAsIsoCodeString(): string
    {
        return $this->currency->getCurrencyCode();
    }

    #[Override]
    public function unitOfMeasure(): IsUnitOfMeasure
    {
        return $this->currency();
    }

    #[Override]
    public function toUnitOfMeasureAsSymbolString(): string
    {
        throw new RuntimeException('currency symbols not implemented yet');
    }

    #[Override]
    public function scaled(): IsScaled
    {
        return $this->currency();
    }

    #[Override]
    public function toScaledAsString(): string
    {
        return (string) $this->toScaledAsInt();
    }

    #[Override]
    public function toScaledAsInt(): int
    {
        return $this->scale;
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $other->currency->isEqualTo($this->currency)
            && $other->scale === $this->scale;
    }
}
