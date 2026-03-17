<?php

declare(strict_types=1);

namespace Nauta\Domain\Tests\Unit\Monetary\Base;

use Nauta\Domain\Implementation\Monetary\Base\Currency;
use PHPUnit\Framework\TestCase;

final class CurrencyTest extends TestCase
{
    public function testConstructAndGetCurrencyIsoCode(): void
    {
        $currency = new Currency('EUR');

        $this->assertSame('EUR', $currency->getCurrencyIsoCode());
    }

    public function testGetCurrencyReturnsNewInstance(): void
    {
        $currency = new Currency('USD');
        $got = $currency->getCurrency();

        $this->assertInstanceOf(Currency::class, $got);
        $this->assertSame('USD', $got->getCurrencyIsoCode());
        $this->assertNotSame($currency, $got);
    }

    public function testIsEqualToWithSameCode(): void
    {
        $a = new Currency('EUR');
        $b = new Currency('EUR');

        $this->assertTrue($a->isEqualTo($b));
        $this->assertTrue($b->isEqualTo($a));
    }

    public function testIsEqualToWithDifferentCode(): void
    {
        $a = new Currency('EUR');
        $b = new Currency('USD');

        $this->assertFalse($a->isEqualTo($b));
        $this->assertFalse($b->isEqualTo($a));
    }
}
