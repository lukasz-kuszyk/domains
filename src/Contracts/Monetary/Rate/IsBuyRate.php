<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Rate;

interface IsBuyRate extends IsExchangeRate
{
    public function getRate(): IsBuyRate;
}
