<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Operation;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Monetary\Base\IsCurrency;
use Nauta\Domain\Contracts\Monetary\Base\IsMoney;

interface IsMoneyExchangeOperation extends IsSelfEquatable
{
    public function getOperation(): IsMoneyExchangeOperation;

    public function getSourceMoney(): IsMoney;

    public function getTargetCurrency(): IsCurrency;

    /**
     * @return IsMoney The result of the exchange in target currency
     */
    public function getResult(): IsMoney;
}
