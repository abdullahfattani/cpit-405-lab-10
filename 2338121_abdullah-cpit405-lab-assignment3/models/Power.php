<?php
// Student: Abdullah Alfattani | Student ID: 2338121

function power(float $base, int $exponent): float {
    if (!is_finite($base) || abs($exponent) > 10000) throw new InvalidArgumentException('Use a finite base and an exponent between -10000 and 10000.');
    if ($base == 0.0 && $exponent < 0) throw new InvalidArgumentException('Zero cannot have a negative exponent.');
    // Exponentiation by squaring; 0^0 follows PHP convention and is defined as 1.
    $negative = $exponent < 0; $n = abs($exponent); $result = 1.0;
    $factor = $negative ? 1.0 / $base : $base;
    while ($n > 0) {
        if ($n % 2 === 1) $result *= $factor;
        $n = intdiv($n, 2);
        if ($n > 0) $factor *= $factor;
    }
    if (!is_finite($result)) throw new InvalidArgumentException('The result exceeds the supported numeric range.');
    return $result;
}
