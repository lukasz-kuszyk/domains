<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Base;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use InvalidArgumentException;
use Nauta\Domain\Contracts\Base\IsPercentage;
use Nauta\Domain\Contracts\Base\IsUnitOfMeasure;
use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Override;

final readonly class Percentage implements IsPercentage
{
    private function __construct(
        private BigDecimal $value,
    ) {
    }

    public static function fromDecimal(
        float|int|string $value,
    ): self {
        try {
            return new self(BigDecimal::of((string) $value));
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    public static function fromPercentage(
        float|int|string $value,
    ): self{
        try {
            return new self(BigDecimal::of((string) $value)->dividedByExact(100));
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    #[Override]
    public function percentage(): IsPercentage
    {
        return new self($this->value);
    }

    #[Override]
    public function toPercentageAsDecimalString(): string
    {
        return $this->value->toString();
    }

    #[Override]
    public function toPercentageAsPercentageString(): string
    {
        try {
            return $this->value->multipliedBy(100)->toString();
        } catch (MathException $exception) {
            throw new InvalidArgumentException(previous: $exception);
        }
    }

    #[Override]
    public function equals(IsSelfEquatable $other): bool
    {
        try {
            return $other instanceof self
                && $other->value->isEqualTo($this->value);
        } catch (MathException) {
            return false;
        }
    }

    #[Override]
    public function unitOfMeasure(): IsUnitOfMeasure
    {
        return $this->percentage();
    }

    #[Override]
    public function toUnitOfMeasureAsSymbolString(): string
    {
        return '%';
    }
}
