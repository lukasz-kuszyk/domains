<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Tax\Base;

use InvalidArgumentException;
use Nauta\Domain\Implementation\Tax\Base\TaxAmount;
use Nauta\Domain\Implementation\Tax\Common\Gross;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TaxAmountTest extends TestCase
{
    private const int SCALE = 2;

    public function testCreateAndAmountAsNumericString(): void
    {
        $amount = TaxAmount::create(100.50, self::SCALE);
        $this->assertSame('100.50', $amount->toAmountAsNumericString());
    }

    public function testAmountReturnsNewInstanceWithSameValue(): void
    {
        $amount = TaxAmount::create(42.75, self::SCALE);
        $got = $amount->amount();

        $this->assertSame('42.75', $got->toAmountAsNumericString());
        $this->assertNotSame($amount, $got);
    }

    #[DataProvider('equalsProvider')]
    public function testEquals(float|int|string $a, float|int|string $b, bool $expected): void
    {
        $amountA = TaxAmount::create($a, self::SCALE);
        $amountB = TaxAmount::create($b, self::SCALE);

        $this->assertSame($expected, $amountA->equals($amountB));
        $this->assertSame($expected, $amountB->equals($amountA));
    }

    /**
     * @return array<string, array{float|int|string, float|int|string, bool}>
     */
    public static function equalsProvider(): array
    {
        return [
            'same float' => [100.50, 100.50, true],
            'same int' => [100, 100, true],
            'different' => [100.50, 100.51, false],
            'zero' => [0.0, 0.0, true],
        ];
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $amount = TaxAmount::create(100, self::SCALE);
        $gross = new Gross($amount);

        $this->assertFalse($amount->equals($gross));
    }

    public function testAcceptsInt(): void
    {
        $amount = TaxAmount::create(42, self::SCALE);
        $this->assertSame('42.00', $amount->toAmountAsNumericString());
    }

    public function testThrowsWhenAmountExceedsScale(): void
    {
        $this->expectException(InvalidArgumentException::class);
        TaxAmount::create(100.123, self::SCALE);
    }
}
