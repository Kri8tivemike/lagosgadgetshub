<?php

namespace Webkul\Core\Concerns;

use Webkul\Core\Contracts\Currency;
use Webkul\Core\Enums\CurrencyPositionEnum;

trait CurrencyFormatter
{
    /**
     * Format currency.
     */
    public function formatCurrency(?float $price, Currency $currency): string
    {
        if ($currency->currency_position) {
            return $this->useCustomCurrencyFormatter($price, $currency);
        }

        return $this->useDefaultCurrencyFormatter($price, $currency);
    }

    /**
     * Use default formatter.
     */
    public function useDefaultCurrencyFormatter(?float $price, Currency $currency): string
    {
        // Check if NumberFormatter class exists (intl extension is available)
        if (class_exists('\NumberFormatter')) {
            $formatter = new \NumberFormatter(app()->getLocale(), \NumberFormatter::CURRENCY);

            if ($currency->symbol) {
                /**
                 * If, somehow, the currency symbol mentioned matches with the user-defined symbol,
                 * then we can simply use the 'formatCurrency' method.
                 */
                if ($this->currencySymbol($currency) == $currency->symbol) {
                    return $formatter->formatCurrency($price, $currency->code);
                }

                $formatter->setSymbol(\NumberFormatter::CURRENCY_SYMBOL, $currency->symbol);

                return $formatter->format($price);
            }

            return $formatter->formatCurrency($price, $currency->code);
        }

        // Fallback when NumberFormatter is not available
        return $this->fallbackCurrencyFormatter($price, $currency);
    }

    /**
     * Use custom formatter.
     */
    public function useCustomCurrencyFormatter(?float $price, Currency $currency): string
    {
        // Check if NumberFormatter class exists (intl extension is available)
        if (class_exists('\NumberFormatter')) {
            $formatter = new \NumberFormatter(app()->getLocale(), \NumberFormatter::CURRENCY);

            $formatter->setSymbol(\NumberFormatter::CURRENCY_SYMBOL, '');

            $formatter->setAttribute(\NumberFormatter::FRACTION_DIGITS, $currency->decimal ?? 2);

            $formattedCurrency = preg_replace('/^\s+|\s+$/u', '', $formatter->format($price));

            if (! empty($currency->group_separator)) {
                $formattedCurrency = str_replace(
                    $formatter->getSymbol(\NumberFormatter::GROUPING_SEPARATOR_SYMBOL),
                    $currency->group_separator,
                    $formattedCurrency
                );
            }

            if (
                $currency->decimal > 0
                && ! empty($currency->decimal_separator)
            ) {
                $formattedCurrency = str_replace(
                    $formatter->getSymbol(\NumberFormatter::DECIMAL_SEPARATOR_SYMBOL),
                    $currency->decimal_separator,
                    $formattedCurrency
                );
            }

            $symbol = ! empty($currency->symbol)
                ? $currency->symbol
                : $currency->code;

            return match ($currency->currency_position) {
                CurrencyPositionEnum::LEFT->value             => $symbol.$formattedCurrency,
                CurrencyPositionEnum::LEFT_WITH_SPACE->value  => $symbol.' '.$formattedCurrency,
                CurrencyPositionEnum::RIGHT->value            => $formattedCurrency.$symbol,
                CurrencyPositionEnum::RIGHT_WITH_SPACE->value => $formattedCurrency.' '.$symbol,
            };
        }

        // Fallback when NumberFormatter is not available
        return $this->fallbackCurrencyFormatter($price, $currency);
    }

    /**
     * Fallback currency formatter when intl extension is not available.
     */
    private function fallbackCurrencyFormatter(?float $price, Currency $currency): string
    {
        $price = $price ?? 0;
        $decimal = $currency->decimal ?? 2;
        $groupSeparator = $currency->group_separator ?? ',';
        $decimalSeparator = $currency->decimal_separator ?? '.';
        
        // Format the number with specified decimal places
        $formattedPrice = number_format($price, $decimal, $decimalSeparator, $groupSeparator);
        
        $symbol = ! empty($currency->symbol) ? $currency->symbol : $currency->code;
        
        // Apply currency position
        if ($currency->currency_position) {
            return match ($currency->currency_position) {
                CurrencyPositionEnum::LEFT->value             => $symbol.$formattedPrice,
                CurrencyPositionEnum::LEFT_WITH_SPACE->value  => $symbol.' '.$formattedPrice,
                CurrencyPositionEnum::RIGHT->value            => $formattedPrice.$symbol,
                CurrencyPositionEnum::RIGHT_WITH_SPACE->value => $formattedPrice.' '.$symbol,
                default => $symbol.$formattedPrice,
            };
        }
        
        // Default left position
        return $symbol.$formattedPrice;
    }

    /**
     * Return currency symbol from currency code.
     *
     * @param  string|\Webkul\Core\Contracts\Currency  $currency
     */
    public function currencySymbol($currency): string
    {
        $code = $currency instanceof \Webkul\Core\Contracts\Currency ? $currency->code : $currency;

        // Check if NumberFormatter class exists (intl extension is available)
        if (class_exists('\NumberFormatter')) {
            $formatter = new \NumberFormatter(app()->getLocale().'@currency='.$code, \NumberFormatter::CURRENCY);
            return $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
        }

        // Fallback currency symbols when NumberFormatter is not available
        $currencySymbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CNY' => '¥',
            'INR' => '₹',
            'NGN' => '₦',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'CHF' => 'CHF',
            'SEK' => 'kr',
            'NOK' => 'kr',
            'DKK' => 'kr',
            'PLN' => 'zł',
            'CZK' => 'Kč',
            'HUF' => 'Ft',
            'RUB' => '₽',
            'BRL' => 'R$',
            'MXN' => '$',
            'ZAR' => 'R',
            'KRW' => '₩',
            'SGD' => 'S$',
            'HKD' => 'HK$',
            'NZD' => 'NZ$',
            'THB' => '฿',
            'MYR' => 'RM',
            'PHP' => '₱',
            'IDR' => 'Rp',
            'VND' => '₫',
        ];

        return $currencySymbols[$code] ?? $code;
    }
}
