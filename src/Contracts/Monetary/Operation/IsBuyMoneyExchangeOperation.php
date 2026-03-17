<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Operation;

use Nauta\Domain\Contracts\Monetary\Rate\IsBuyRate;

interface IsBuyMoneyExchangeOperation extends IsMoneyExchangeOperation
{
    public function getOperation(): IsBuyMoneyExchangeOperation;

    public function getBuyRate(): IsBuyRate;
}
