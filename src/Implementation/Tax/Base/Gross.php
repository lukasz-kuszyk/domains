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

final readonly class Gross implements IsGross
{
    public function __construct(
        private IsAmount $amount,
    ) {
    }

    public static function fromNetAndVat(IsNet $net, IsVatValue $vatValue): self
    {
        return new self($net->addVatValue($vatValue));
    }

    public function subtractVatValue(IsVatValue $vatValue): IsNet
    {
        try {
            $value = BigDecimal::fromFloatShortest($this->amount->getAmountAsNumber())
                ->minus(BigDecimal::fromFloatShortest($vatValue->getAmountAsNumber()))
                ->toFloat();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new Net(new Amount($value));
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
