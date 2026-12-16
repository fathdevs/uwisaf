<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float $value, bool $prefix = true): string
    {
        $formatted = number_format((float) $value, 0, ',', '.');

        return ($prefix ? 'Rp ' : '').$formatted;
    }
}
