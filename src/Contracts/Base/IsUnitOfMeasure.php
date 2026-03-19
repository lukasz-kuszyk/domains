<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Base;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

interface IsUnitOfMeasure extends IsSelfEquatable
{
    public function unitOfMeasure(): IsUnitOfMeasure;

    public function toUnitOfMeasureAsSymbolString(): string;
}
