<?php

namespace App\Support;

class Currency
{
    // Taux fixe EUR -> XOF
    public const EUR_TO_XOF = 655.957;

    // Convertit un montant en EUR vers XOF
    public static function eurToXof(float $eur, int $decimals = 0): float
    {
        return round($eur * self::EUR_TO_XOF, $decimals);
    }

    // Convertit un montant en XOF vers EUR (utile pour requêtes en base)
    public static function xofToEur(float $xof, int $decimals = 2): float
    {
        if (self::EUR_TO_XOF == 0) {
            return 0.0;
        }

        return round($xof / self::EUR_TO_XOF, $decimals);
    }
}
