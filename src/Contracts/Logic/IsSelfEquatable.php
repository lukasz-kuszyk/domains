<?php

declare(strict_types=1);

namespace Nauta\Domain\Contracts\Logic;

/**
 * @psalm-template T of IsSelfEquatable
 */
interface IsSelfEquatable
{
    /**
     * @psalm-param T $other
     */
    public function isEqualTo(IsSelfEquatable $other): bool;
}