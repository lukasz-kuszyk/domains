<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Rate;

interface IsSellRate extends IsExchangeRate
{
    public function getRate(): IsSellRate;
}
