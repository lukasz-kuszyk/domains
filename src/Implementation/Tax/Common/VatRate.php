<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Common;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsPercentage;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Base\IsUnitOfMeasure;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;
use Nauta\Domain\Contracts\Tax\Common\IsVatRate;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Override;

final readonly class VatRate implements IsVatRate
{
    private function __construct(
        private IsPercentage $percentage,
        private IsTaxAmount $amount,
    ) {
    }

    public static function fromPercentage(IsPercentage $percentage): self
    {
        try {
            return new self(
                $percentage,
                TaxAmount::create(
                    $percentage->toPercentageAsDecimalString(),
                    BigDecimal::of($percentage->toPercentageAsDecimalString())->getScale(),
                ),
            );
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    #[Override]
    public function vatRate(): IsVatRate
    {
        return new self(
            $this->percentage,
            $this->amount,
        );
    }

    #[Override]
    public function percentage(): IsPercentage
    {
        return $this->percentage->percentage();
    }

    #[Override]
    public function toPercentageAsDecimalString(): string
    {
        return $this->percentage->toPercentageAsDecimalString();
    }

    #[Override]
    public function toPercentageAsPercentageString(): string
    {
        return $this->percentage->toPercentageAsPercentageString();
    }

    #[Override]
    public function unitOfMeasure(): IsUnitOfMeasure
    {
        return $this->percentage->unitOfMeasure();
    }

    #[Override]
    public function toUnitOfMeasureAsSymbolString(): string
    {
        return $this->percentage->toUnitOfMeasureAsSymbolString();
    }

    #[Override]
    public function scaled(): IsScaled
    {
        return $this->amount->scaled();
    }

    #[Override]
    public function toScaledAsString(): string
    {
        return $this->amount->toScaledAsString();
    }

    #[Override]
    public function toScaledAsInt(): int
    {
        return $this->amount->toScaledAsInt();
    }

    #[Override]
    public function amount(): IsTaxAmount
    {
        return $this->amount->amount();
    }

    #[Override]
    public function toAmountAsNumericString(): string
    {
        return $this->amount->toAmountAsNumericString();
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $other->percentage()->equals($this->percentage)
            && $other->amount()->equals($this->amount);
    }
}
