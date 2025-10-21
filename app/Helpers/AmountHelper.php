<?php

namespace App\Helpers;

class AmountHelper
{
    /**
     * Convierte centavos a monto normal
     */
    public static function toNormalAmount($cents)
    {
        return $cents !== null ? $cents / 100 : null;
    }
}
