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

final readonly class Net implements IsNet
{
    public function __construct(
        private IsTaxAmount $amount,
    ) {
    }

    public static function fromGrossAndVat(IsGross $gross, IsVatValue $vatValue): self
    {
        return new self(
            $gross->subtractVatValue($vatValue),
        );
    }

    #[Override]
    public function net(): IsNet
    {
        return new self(
            $this->amount->amount(),
        );
    }

    public function addVatValue(IsVatValue $vatValue): IsGross
    {
        try {
            $value = BigDecimal::of($this->toAmountAsNumericString())
                ->plus(BigDecimal::of($vatValue->toAmountAsNumericString()))
                ->toString();
        } catch (MathException $e) {
            throw new InvalidArgumentException(previous: $e);
        }

        return new Gross(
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
