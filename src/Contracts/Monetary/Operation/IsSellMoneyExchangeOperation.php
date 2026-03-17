<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Operation;

use Nauta\Domain\Contracts\Monetary\Rate\IsSellRate;

interface IsSellMoneyExchangeOperation extends IsMoneyExchangeOperation
{
    public function getOperation(): IsSellMoneyExchangeOperation;

    public function getSellRate(): IsSellRate;
}
