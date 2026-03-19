<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Logic;

interface IsSelfEquatable
{
    public function equals(IsSelfEquatable $other): bool;
}
