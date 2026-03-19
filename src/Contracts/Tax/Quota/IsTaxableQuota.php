<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Quota;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Common\IsGross;
use Nauta\Domain\Contracts\Tax\Common\IsNet;
use Nauta\Domain\Contracts\Tax\Common\IsVatRate;
use Nauta\Domain\Contracts\Tax\Common\IsVatValue;

interface IsTaxableQuota extends IsSelfEquatable
{
    public function gross(): IsGross;

    public function net(): IsNet;

    public function vatRate(): IsVatRate;

    public function vatValue(): IsVatValue;
}
