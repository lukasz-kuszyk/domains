<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Base;

use Nauta\Domain\Implementation\Base\Percentage;
use Nauta\Domain\Implementation\Tax\Common\VatRate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PercentageTest extends TestCase
{
    public function testFromDecimalCreatesWithDecimalValue(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $this->assertSame('0.23', $percentage->toPercentageAsDecimalString());
    }

    public function testFromDecimalAcceptsFloat(): void
    {
        $percentage = Percentage::fromDecimal(0.23);
        $this->assertSame('0.23', $percentage->toPercentageAsDecimalString());
    }

    public function testFromDecimalAcceptsInt(): void
    {
        $percentage = Percentage::fromDecimal(1);
        $this->assertSame('1', $percentage->toPercentageAsDecimalString());
    }

    public function testFromPercentageConvertsToDecimal(): void
    {
        $percentage = Percentage::fromPercentage(23);
        $this->assertSame('0.23', $percentage->toPercentageAsDecimalString());
    }

    public function testFromPercentageAcceptsString(): void
    {
        $percentage = Percentage::fromPercentage('100');
        $this->assertSame('1', $percentage->toPercentageAsDecimalString());
    }

    public function testPercentageReturnsNewInstanceWithSameValue(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $got = $percentage->percentage();

        $this->assertSame('0.23', $got->toPercentageAsDecimalString());
        $this->assertNotSame($percentage, $got);
    }

    public function testUnitOfMeasureReturnsPercentage(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $got = $percentage->unitOfMeasure();

        $this->assertSame('0.23', $got->toPercentageAsDecimalString());
        $this->assertNotSame($percentage, $got);
    }

    public function testUnitOfMeasureAsStringReturnsPercentSymbol(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $this->assertSame('%', $percentage->toUnitOfMeasureAsSymbolString());
    }

    #[DataProvider('equalsProvider')]
    public function testEquals(float|int|string $a, float|int|string $b, bool $expected): void
    {
        $percentageA = Percentage::fromDecimal($a);
        $percentageB = Percentage::fromDecimal($b);

        $this->assertSame($expected, $percentageA->equals($percentageB));
        $this->assertSame($expected, $percentageB->equals($percentageA));
    }

    /**
     * @return array<string, array{float|int|string, float|int|string, bool}>
     */
    public static function equalsProvider(): array
    {
        return [
            'same decimal string' => ['0.23', '0.23', true],
            'same float' => [0.23, 0.23, true],
            'same int' => [1, 1, true],
            'different' => ['0.23', '0.08', false],
            'zero' => ['0', '0', true],
        ];
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $percentage = Percentage::fromDecimal('0.23');
        $vatRate = VatRate::fromPercentage($percentage);

        $this->assertFalse($percentage->equals($vatRate));
    }

    public function testFromDecimalThrowsForInvalidInput(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Percentage::fromDecimal('not-a-number');
    }

    public function testFromPercentageThrowsForInvalidInput(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Percentage::fromPercentage('invalid');
    }
}
