<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Base;

use Nauta\Domain\Contracts\Common\IsAmount;

interface IsGross extends IsAmount
{
    public function subtractVatValue(IsVatValue $vatValue): IsNet;
}
