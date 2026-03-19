<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Base;

use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Monetary\Common\IsCurrency;

interface IsMonetaryAmount extends IsScaled
{
    public function amount(): IsMonetaryAmount;

    public function currency(): IsCurrency;

    /**
     * @return numeric-string
     */
    public function toAmountAsNumericString(): string;

    public function toAmountAsMinorUnitString(): string;

    public function toAmountAsMinorUnitInt(): int;
}
