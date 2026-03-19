<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Base;

interface IsPercentage extends IsUnitOfMeasure
{
    public function percentage(): IsPercentage;

    public function toPercentageAsDecimalString(): string;

    public function toPercentageAsPercentageString(): string;
}
