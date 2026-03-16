<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

interface IsCurrency extends IsSelfEquatable
{
    public function getCurrency(): IsCurrency;

    /**
     * @return string ISO 4217 Currency Code
     */
    public function getCurrencyIsoCode(): string;
}
