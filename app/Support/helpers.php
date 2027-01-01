<?php

if (! function_exists('pkr')) {
    function pkr(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'Rs. ' . number_format($value, 0);
    }
}
