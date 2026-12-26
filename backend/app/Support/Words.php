<?php

namespace App\Support;

/** Amounts in English words, for printed documents. (The intl extension is not on every host.) */
class Words
{
    private const SMALL = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
        'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];

    private const TENS = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    private const UNITS = [1_000_000_000_000 => 'Trillion', 1_000_000_000 => 'Billion', 1_000_000 => 'Million', 1000 => 'Thousand', 100 => 'Hundred'];

    public static function money(int $cents): string
    {
        $rest = $cents % 100;

        return (self::number(intdiv($cents, 100)) ?: 'Zero').($rest ? ' and Cents '.self::number($rest) : '').' only';
    }

    private static function number(int $n): string
    {
        foreach (self::UNITS as $size => $name) {
            if ($n >= $size) {
                return trim(self::number(intdiv($n, $size)).' '.$name.' '.self::number($n % $size));
            }
        }

        return $n < 20 ? self::SMALL[$n] : trim(self::TENS[intdiv($n, 10)].' '.self::SMALL[$n % 10]);
    }
}
