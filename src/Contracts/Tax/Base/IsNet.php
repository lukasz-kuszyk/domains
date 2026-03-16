<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Base;

use Nauta\Domain\Contracts\Common\IsAmount;

interface IsNet extends IsAmount
{
    public function addVatValue(IsVatValue $vatValue): IsGross;
}
