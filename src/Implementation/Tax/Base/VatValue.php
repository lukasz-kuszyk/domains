<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Base;

use Nauta\Domain\Contracts\Common\IsAmount;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsGross;
use Nauta\Domain\Contracts\Tax\Base\IsNet;
use Nauta\Domain\Contracts\Tax\Base\IsVatRate;
use Nauta\Domain\Contracts\Tax\Base\IsVatValue;
use Nauta\Domain\Implementation\Common\Amount;
use Brick\Math\BigDecimal;
use Brick\Math\BigInteger;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;

final readonly class VatValue implements IsVatValue
{
    public function __construct(
        private IsAmount $amount,
    ) {
    }

    public static function fromNetAndRate(IsNet $net, IsVatRate $vatRate): self
    {
        try {
            $value = BigDecimal::fromFloatShortest($vatRate->getRateAsFraction())
                ->multipliedBy(BigDecimal::fromFloatShortest($net->getAmountAsNumber()))
                ->toScale(2, RoundingMode::HalfUp);
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new self(new Amount($value->toFloat()));
    }

    public static function fromGrossAndRate(IsGross $gross, IsVatRate $vatRate): self
    {
        try {
        $ratePercentPlusOne = BigDecimal::fromFloatShortest($vatRate->getRateAsFraction())
            ->plus(BigInteger::one());

            $value = BigDecimal::fromFloatShortest($gross->getAmountAsNumber())
                ->multipliedBy(BigDecimal::fromFloatShortest($vatRate->getRateAsFraction()))
                ->dividedBy($ratePercentPlusOne, 2, RoundingMode::HalfUp);
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new self(new Amount($value->toFloat()));
    }

    public function getAmount(): IsAmount
    {
        return $this->amount->getAmount();
    }

    public function getAmountAsNumber(): float|int
    {
        return $this->amount->getAmountAsNumber();
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->amount->isEqualTo($other->amount);
    }
}
