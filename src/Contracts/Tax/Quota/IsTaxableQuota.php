<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Tax\Quota;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;
use Nauta\Domain\Contracts\Tax\Base\IsGross;
use Nauta\Domain\Contracts\Tax\Base\IsNet;
use Nauta\Domain\Contracts\Tax\Base\IsVatRate;
use Nauta\Domain\Contracts\Tax\Base\IsVatValue;

interface IsTaxableQuota extends IsSelfEquatable
{
    public function getGross(): IsGross;

    public function getNet(): IsNet;

    public function getVatRate(): IsVatRate;

    public function getVatValue(): IsVatValue;
}
