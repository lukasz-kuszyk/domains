<?php

declare(strict_types=1);

namespace Nauta\Domain\Implementation\Monetary\Base;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Base\IsCurrency;

final readonly class Currency implements IsCurrency
{
    public function __construct(
        private string $isoCode,
    ) {
    }

    public function getCurrency(): IsCurrency
    {
        return new self($this->isoCode);
    }

    public function getCurrencyIsoCode(): string
    {
        return $this->isoCode;
    }

    public function isEqualTo(IsSelfEquatable $other): bool
    {
        return $other instanceof self && $this->isoCode === $other->isoCode;
    }
}
