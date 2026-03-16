<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Base;

use Nauta\Domain\Contracts\Common\IsAmount;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsGross;
use Nauta\Domain\Contracts\Tax\Base\IsNet;
use Nauta\Domain\Contracts\Tax\Base\IsVatValue;
use Nauta\Domain\Implementation\Common\Amount;
use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use InvalidArgumentException;

final readonly class Net implements IsNet
{
    public function __construct(
        private IsAmount $amount,
    ) {
    }

    public static function fromGrossAndVat(IsGross $gross, IsVatValue $vatValue): self
    {
        return new self($gross->subtractVatValue($vatValue));
    }

    public function addVatValue(IsVatValue $vatValue): IsGross
    {
        try {
            $value = BigDecimal::fromFloatShortest($this->getAmountAsNumber())
                ->plus(BigDecimal::fromFloatShortest($vatValue->getAmountAsNumber()))
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new Gross(new Amount($value));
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
