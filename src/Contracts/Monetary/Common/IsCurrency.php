<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Monetary\Common;

use Nauta\Domain\Contracts\Base\IsScaled;
use Nauta\Domain\Contracts\Base\IsUnitOfMeasure;

interface IsCurrency extends IsUnitOfMeasure, IsScaled
{
    public function currency(): IsCurrency;

    /**
     * @return string   ISO 4217 Currency Code
     */
    public function toCurrencyAsIsoCodeString(): string;
}
