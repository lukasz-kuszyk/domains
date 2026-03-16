<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary;

use Nauta\Domain\Contracts\Common\IsAmount;
use Nauta\Domain\Contracts\Common\IsAmountWhole;

interface IsMoney extends IsAmount, IsCurrency
{
    public function getMoney(): IsMoney;

    public function getMinorAmount(): IsAmountWhole;
}
