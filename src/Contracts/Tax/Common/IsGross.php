<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Common;

use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;

interface IsGross extends IsTaxAmount
{
    public function gross(): IsGross;

    public function subtractVatValue(IsVatValue $vatValue): IsNet;
}
