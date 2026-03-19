<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Common;

use Nauta\Domain\Contracts\Base\IsPercentage;
use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;

interface IsVatRate extends IsPercentage, IsTaxAmount
{
    public function vatRate(): IsVatRate;
}
