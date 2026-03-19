<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Base;

use Nauta\Domain\Contracts\Base\IsScaled;

interface IsTaxAmount extends IsScaled
{
    public function amount(): IsTaxAmount;

    /**
     * @return numeric-string
     */
    public function toAmountAsNumericString(): string;
}
