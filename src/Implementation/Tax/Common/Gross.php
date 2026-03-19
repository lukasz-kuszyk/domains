<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Common;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;
use Nauta\Domain\Contracts\Tax\Common\IsGross;
use Nauta\Domain\Contracts\Tax\Common\IsNet;
use Nauta\Domain\Contracts\Tax\Common\IsVatValue;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Override;

final readonly class Gross implements IsGross
{
    public function __construct(
        private IsTaxAmount $amount,
    ) {
    }

    public static function fromNetAndVatValue(IsNet $net, IsVatValue $vatValue): self
    {
        return new self(
            $net->addVatValue($vatValue)->amount(),
        );
    }

    #[Override]
    public function gross(): IsGross
    {
        return new self(
            $this->amount->amount(),
        );
    }

    #[Override]
    public function subtractVatValue(IsVatValue $vatValue): IsNet
    {
        try {
            $value = BigDecimal::of($this->amount->toAmountAsNumericString())
                ->minus($vatValue->toAmountAsNumericString())
                ->toString();
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }

        return new Net(
            TaxAmount::create($value, $this->toScaledAsInt()),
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
            && $other->amount()->equals($this->amount());
    }
}
