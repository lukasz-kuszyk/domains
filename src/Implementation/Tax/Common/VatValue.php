<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Common;

use Brick\Math\BigDecimal;
use Brick\Math\BigInteger;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;
use Nauta\Domain\Contracts\Tax\Common\IsGross;
use Nauta\Domain\Contracts\Tax\Common\IsNet;
use Nauta\Domain\Contracts\Tax\Common\IsVatRate;
use Nauta\Domain\Contracts\Tax\Common\IsVatValue;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Override;

final readonly class VatValue implements IsVatValue
{
    public function __construct(
        private IsTaxAmount $amount,
    ) {
    }

    public static function fromNetAndRate(IsNet $net, IsVatRate $vatRate): self
    {
        try {
            $value = BigDecimal::of($vatRate->toPercentageAsDecimalString())
                ->multipliedBy(BigDecimal::of($net->toAmountAsNumericString()))
                ->toScale($net->toScaledAsInt(), RoundingMode::HalfUp)
                ->toString();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new self(
            TaxAmount::create($value, $net->toScaledAsInt()),
        );
    }

    public static function fromGrossAndRate(IsGross $gross, IsVatRate $vatRate): self
    {
        try {
        $ratePercentPlusOne = BigDecimal::of($vatRate->toAmountAsNumericString())
            ->plus(BigInteger::one());

            $value = BigDecimal::of($gross->toAmountAsNumericString())
                ->multipliedBy(BigDecimal::of($vatRate->percentage()->toPercentageAsDecimalString()))
                ->dividedBy($ratePercentPlusOne, $gross->toScaledAsInt(), RoundingMode::HalfUp)
                ->toString();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new self(
            TaxAmount::create($value, $gross->toScaledAsInt()),
        );
    }

    #[Override]
    public function vatValue(): IsVatValue
    {
        return new self(
            $this->amount->amount(),
        );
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
    public function equals(IsSelfEquatable $other): bool
    {
        return $other instanceof self
            && $other->amount()->equals($this->amount());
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
}
