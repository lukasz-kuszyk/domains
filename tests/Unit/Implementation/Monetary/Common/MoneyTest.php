<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Monetary\Common;

use InvalidArgumentException;
use Nauta\Domain\Implementation\Monetary\Common\Currency;
use Nauta\Domain\Implementation\Monetary\Common\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function testFromMinorAmountAndCurrencyIsoCodeCreatesWithCorrectAmount(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1050, 'EUR');

        $this->assertSame('10.50', $money->toAmountAsNumericString());
        $this->assertSame('1050', $money->toAmountAsMinorUnitString());
        $this->assertSame(1050, $money->toAmountAsMinorUnitInt());
    }

    public function testFromMinorAmountAcceptsInt(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(10000, 'EUR');
        $this->assertSame('100.00', $money->toAmountAsNumericString());
    }

    public function testFromMinorAmountAcceptsString(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode('500', 'EUR');
        $this->assertSame('5.00', $money->toAmountAsNumericString());
    }

    public function testFromMinorAmountAcceptsFloat(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1234.0, 'EUR');
        $this->assertSame('12.34', $money->toAmountAsNumericString());
    }

    public function testFromMinorAmountZero(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(0, 'EUR');
        $this->assertSame('0.00', $money->toAmountAsNumericString());
        $this->assertSame(0, $money->toAmountAsMinorUnitInt());
    }

    public function testJpyWithNoDecimalPlaces(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1000, 'JPY');
        $this->assertSame('1000', $money->toAmountAsNumericString());
        $this->assertSame(1000, $money->toAmountAsMinorUnitInt());
    }

    public function testAmountReturnsNewInstanceWithSameValue(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1050, 'EUR');
        $got = $money->amount();

        $this->assertSame('10.50', $got->toAmountAsNumericString());
        $this->assertNotSame($money, $got);
    }

    public function testCurrencyReturnsCurrency(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(100, 'EUR');
        $currency = $money->currency();

        $this->assertSame('EUR', $currency->toCurrencyAsIsoCodeString());
    }

    public function testScaledReturnsAmount(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1050, 'EUR');
        $got = $money->scaled();

        $this->assertSame('2', $got->toScaledAsString());
        $this->assertSame(2, $got->toScaledAsInt());
    }

    public function testToScaledAsIntReturnsCurrencyFractionDigits(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(1000, 'JPY');
        $this->assertSame(0, $money->toScaledAsInt());
    }

    #[DataProvider('equalsProvider')]
    public function testEquals(int|string $minorA, string $codeA, int|string $minorB, string $codeB, bool $expected): void
    {
        $suppressDeprecation = $codeA !== $codeB;
        if ($suppressDeprecation) {
            set_error_handler(static fn () => true, E_USER_DEPRECATED);
        }
        try {
            $moneyA = Money::fromMinorAmountAndCurrencyIsoCode($minorA, $codeA);
            $moneyB = Money::fromMinorAmountAndCurrencyIsoCode($minorB, $codeB);

        $this->assertSame($expected, $moneyA->equals($moneyB));
        $this->assertSame($expected, $moneyB->equals($moneyA));
    }

    /**
     * @return array<string, array{int|string, string, int|string, string, bool}>
     */
    public static function equalsProvider(): array
    {
        return [
            'same eur amount' => [1050, 'EUR', 1050, 'EUR', true],
            'same zero' => [0, 'EUR', 0, 'EUR', true],
            'different amount same currency' => [1050, 'EUR', 1051, 'EUR', false],
            'same amount different currency' => [100, 'EUR', 100, 'USD', false],
            'different both' => [100, 'EUR', 200, 'USD', false],
        ];
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $money = Money::fromMinorAmountAndCurrencyIsoCode(100, 'EUR');
        $currency = Currency::fromCurrencyIsoCode('EUR');

        $this->assertFalse($money->equals($currency));
    }

    public function testThrowsForInvalidCurrencyIsoCode(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Money::fromMinorAmountAndCurrencyIsoCode(100, 'XXX');
    }

    public function testThrowsForInvalidMinorAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Money::fromMinorAmountAndCurrencyIsoCode('not-a-number', 'EUR');
    }
}
