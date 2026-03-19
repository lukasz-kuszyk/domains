<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Tax\Base;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;
use Override;

final readonly class TaxAmount implements IsTaxAmount
{
    private function __construct(
        private BigDecimal $amount,
        private int $scale,
    ) {
        try {
            $this->amount->toScale($this->scale);
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    public static function create(
        float|int|string $amount,
        int $scale,
    ): self {
        try {
            return new self(
                BigDecimal::of((string) $amount),
                $scale,
            );
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    #[Override]
    public function amount(): IsTaxAmount
    {
        return new self(
            amount: $this->amount,
            scale: $this->scale,
        );
    }

    #[Override]
    public function toAmountAsNumericString(): string
    {
        try {
            return $this->amount->toScale($this->scale)->toString();
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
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

    public function toScaledAsInt(): int
    {
        return $this->scale;
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        try {
            return $other instanceof self
                && $other->amount->isEqualTo($this->amount)
                && $other->scale === $this->scale;
        } catch (MathException) {
            return false;
        }
    }
}
