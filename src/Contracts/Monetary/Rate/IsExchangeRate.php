<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Rate;

use Nauta\Domain\Contracts\Common\IsRate;

interface IsExchangeRate extends IsRate
{
    public function getRate(): IsExchangeRate;
}
