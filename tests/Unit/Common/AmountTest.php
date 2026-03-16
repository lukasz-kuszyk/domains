<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Common;

use Nauta\Domain\Implementation\Common\Amount;
use Nauta\Domain\Implementation\Common\AmountWhole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AmountTest extends TestCase
{
    public function testConstructAndGetAmountAsNumber(): void
    {
        $amount = new Amount(100.50);
        $this->assertSame(100.50, $amount->getAmountAsNumber());
    }

    public function testGetAmountReturnsNewInstanceWithSameValue(): void
    {
        $amount = new Amount(42.75);
        $got = $amount->getAmount();

        $this->assertSame(42.75, $got->getAmountAsNumber());
        $this->assertNotSame($amount, $got);
    }

    #[DataProvider('isEqualToProvider')]
    public function testIsEqualTo(float|int $a, float|int $b, bool $expected): void
    {
        $amountA = new Amount($a);
        $amountB = new Amount($b);

        $this->assertSame($expected, $amountA->isEqualTo($amountB));
        $this->assertSame($expected, $amountB->isEqualTo($amountA));
    }

    /**
     * @return array<string, array{float|int, float|int, bool}>
     */
    public static function isEqualToProvider(): array
    {
        return [
            'same float' => [100.50, 100.50, true],
            'same int' => [100, 100, true],
            'different' => [100.50, 100.51, false],
            'zero' => [0.0, 0.0, true],
        ];
    }

    public function testIsEqualToReturnsFalseForDifferentType(): void
    {
        $amount = new Amount(100);
        $other = new AmountWhole(100);

        $this->assertFalse($amount->isEqualTo($other));
    }

    public function testAcceptsInt(): void
    {
        $amount = new Amount(42);
        $this->assertSame(42, $amount->getAmountAsNumber());
    }
}
