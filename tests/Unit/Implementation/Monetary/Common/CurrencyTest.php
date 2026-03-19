<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Implementation\Monetary\Common;

use InvalidArgumentException;
use Nauta\Domain\Implementation\Monetary\Common\Currency;
use Nauta\Domain\Implementation\Monetary\Common\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class CurrencyTest extends TestCase
{
    public function testFromCurrencyIsoCodeCreatesWithValidCode(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $this->assertSame('EUR', $currency->toCurrencyAsIsoCodeString());
    }

    public function testFromCurrencyIsoCodeAcceptsUsd(): void
    {
        $currency = Currency::fromCurrencyIsoCode('USD');
        $this->assertSame('USD', $currency->toCurrencyAsIsoCodeString());
    }

    public function testFromCurrencyIsoCodeAcceptsJpy(): void
    {
        $currency = Currency::fromCurrencyIsoCode('JPY');
        $this->assertSame('JPY', $currency->toCurrencyAsIsoCodeString());
    }

    public function testThrowsForInvalidCurrencyIsoCode(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Currency::fromCurrencyIsoCode('XXX');
    }

    public function testCurrencyReturnsNewInstanceWithSameValue(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $got = $currency->currency();

        $this->assertSame('EUR', $got->toCurrencyAsIsoCodeString());
        $this->assertNotSame($currency, $got);
    }

    public function testToScaledAsIntReturnsFractionDigitsForEur(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $this->assertSame(2, $currency->toScaledAsInt());
    }

    public function testToScaledAsIntReturnsZeroForJpy(): void
    {
        $currency = Currency::fromCurrencyIsoCode('JPY');
        $this->assertSame(0, $currency->toScaledAsInt());
    }

    public function testToScaledAsString(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $this->assertSame('2', $currency->toScaledAsString());
    }

    #[DataProvider('equalsProvider')]
    public function testEquals(string $codeA, string $codeB, bool $expected): void
    {
        $currencyA = Currency::fromCurrencyIsoCode($codeA);
        $currencyB = Currency::fromCurrencyIsoCode($codeB);

        $this->assertSame($expected, $currencyA->equals($currencyB));
        $this->assertSame($expected, $currencyB->equals($currencyA));
    }

    /**
     * @return array<string, array{string, string, bool}>
     */
    public static function equalsProvider(): array
    {
        return [
            'same eur' => ['EUR', 'EUR', true],
            'same usd' => ['USD', 'USD', true],
            'same jpy' => ['JPY', 'JPY', true],
            'different' => ['EUR', 'USD', false],
            'eur vs jpy' => ['EUR', 'JPY', false],
        ];
    }

    public function testEqualsReturnsFalseForDifferentType(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $money = Money::fromMinorAmountAndCurrencyIsoCode(100, 'EUR');

        $this->assertFalse($currency->equals($money));
    }

    public function testToUnitOfMeasureAsSymbolStringThrows(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('currency symbols not implemented yet');
        $currency->toUnitOfMeasureAsSymbolString();
    }

    public function testScaledReturnsCurrency(): void
    {
        $currency = Currency::fromCurrencyIsoCode('EUR');
        $got = $currency->scaled();

        $this->assertSame('EUR', $got->toCurrencyAsIsoCodeString());
        $this->assertSame(2, $got->toScaledAsInt());
    }
}
