<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Common;

use Nauta\Domain\Contracts\Tax\Base\IsTaxAmount;

interface IsVatValue extends IsTaxAmount
{
    public function vatValue(): IsVatValue;
}
