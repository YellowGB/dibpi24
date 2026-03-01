<?php

function calc($w, $d, $z)
{
    $b = 0;
    if ($z == 1) {
        $b = 5.0;
    } elseif ($z == 2) {
        $b = 8.5;
    } elseif ($z == 3) {
        $b = 12.0;
    }
    $v = $w * 0.5;
    if ($w > 50) {
        $v += ($w - 50) * 0.25;
    }
    $k = $d * 0.01 * $b;
    $m = $v + $k;
    if ($w > 100) {
        $m *= 1.15;
    }
    if ($d > 1000) {
        $m *= 0.95;
    }
    $tx = $m * 0.2;
    $m += $tx;
    return round($m, 2);
}

echo calc(75, 500, 2) . "\n";
echo calc(120, 1500, 1) . "\n";
echo calc(30, 200, 3) . "\n";
