<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Base;

use Nauta\Domain\Contracts\Logic\IsSelfEquatable;

interface IsScaled extends IsSelfEquatable
{
    public function scaled(): IsScaled;

    public function toScaledAsString(): string;

    public function toScaledAsInt(): int;
}
