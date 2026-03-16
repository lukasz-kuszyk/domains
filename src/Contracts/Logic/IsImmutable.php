<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Logic;

/**
 * @psalm-template T of IsImmutable
 */
interface IsImmutable
{
    /**
     * @psalm-return T
     */
    public function asNewInstance(): IsImmutable;
}