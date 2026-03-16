<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Common;

interface IsAmountWhole extends IsAmount
{
    public function getAmount(): IsAmountWhole;

    public function getAmountAsNumber(): int;
}
