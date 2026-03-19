<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Common;

use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;

interface IsNet extends IsTaxAmount
{
    public function net(): IsNet;

    public function addVatValue(IsVatValue $vatValue): IsGross;
}
