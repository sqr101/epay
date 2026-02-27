<?php
namespace App\Helpers;

class AmountWords
{
    public static function numberToWords($num)
    {
        $num = (int)$num;

        $units = ['', 'One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten',
                  'Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
        $tens  = ['', '', 'Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
        $scales = ['Thousand','Million','Billion'];

        if ($num === 0) return 'Zero';

        $words = '';
        $numStr = str_pad($num, ceil(strlen($num)/3)*3, '0', STR_PAD_LEFT);
        $groups = str_split($numStr, 3);
        $groupCount = count($groups);

        foreach ($groups as $idx => $group) {
            $groupNum = (int)$group;
            if ($groupNum === 0) continue;

            $groupWords = '';
            $hundreds = (int)($groupNum / 100);
            $remainder = $groupNum % 100;

            if ($hundreds) {
                $groupWords .= $units[$hundreds] . ' Hundred';
                if ($remainder) $groupWords .= ' ';
            }

            if ($remainder < 20) {
                $groupWords .= $units[$remainder];
            } else {
                $groupWords .= $tens[(int)($remainder / 10)];
                if ($remainder % 10) {
                    $groupWords .= '-' . $units[$remainder % 10];
                }
            }

            $scaleIdx = $groupCount - $idx - 1;
            if ($scaleIdx > 0) {
                $groupWords .= ' ' . $scales[$scaleIdx - 1];
            }

            $words .= $groupWords . ' ';
        }

        return trim($words);
    }

    public static function amountToWords($amount)
    {
        $whole   = floor($amount);
        $decimal = round(($amount - $whole) * 100);

        $words = self::numberToWords($whole) . ' Pesos';
        if ($decimal > 0) {
            $words .= " & {$decimal}/100";
        }

        return $words;
    }
}
