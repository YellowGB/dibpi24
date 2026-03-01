<?php

function calc($weight, $distance, $zone)
{
    $rate = 0;
    if ($zone == 1) {
        $rate = 5.0;
    } elseif ($zone == 2) {
        $rate = 8.5;
    } elseif ($zone == 3) {
        $rate = 12.0;
    }

    $base = $weight * 0.5;
    if ($weight > 50) {
        $base += ($weight - 50) * 0.25;
    }

    $distCost = $distance * 0.01 * $rate;
    $total = $base + $distCost;

    if ($weight > 100) {
        $total *= 1.15;
    }
    if ($distance > 1000) {
        $total *= 0.95;
    }

    $tax = $total * 0.2;
    $total += $tax;

    return round($total, 2);
}

echo calc(75, 500, 2) . "\n";
echo calc(120, 1500, 1) . "\n";
echo calc(30, 200, 3) . "\n";
