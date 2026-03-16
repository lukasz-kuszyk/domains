<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Common;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Common\AmountWhole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AmountWholeTest extends TestCase
{
    public function testConstructAndGetAmountAsNumber(): void
    {
        $amount = new AmountWhole(100);
        $this->assertSame(100, $amount->getAmountAsNumber());
    }

    public function testGetAmountReturnsNewInstanceWithSameValue(): void
    {
        $amount = new AmountWhole(42);
        $got = $amount->getAmount();

        $this->assertSame(42, $got->getAmountAsNumber());
        $this->assertNotSame($amount, $got);
    }

    #[DataProvider('isEqualToProvider')]
    public function testIsEqualTo(int $a, int $b, bool $expected): void
    {
        $amountA = new AmountWhole($a);
        $amountB = new AmountWhole($b);

        $this->assertSame($expected, $amountA->isEqualTo($amountB));
        $this->assertSame($expected, $amountB->isEqualTo($amountA));
    }

    /**
     * @return array<string, array{int, int, bool}>
     */
    public static function isEqualToProvider(): array
    {
        return [
            'same' => [100, 100, true],
            'different' => [100, 101, false],
            'zero' => [0, 0, true],
        ];
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $amount = new AmountWhole(100);
        $other = new Amount(100);

        $this->assertFalse($amount->isEqualTo($other));
    }
}
