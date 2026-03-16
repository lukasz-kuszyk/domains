<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Common;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

interface IsAmount extends IsSelfEquatable
{
    public function getAmount(): IsAmount;

    public function getAmountAsNumber(): float|int;
}
