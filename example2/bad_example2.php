<?php

function prc($sg, $wg)
{
    $tw = 0;
    $ts = 0;
    for ($i = 0; $i < count($sg); $i++) {
        $ts += $sg[$i] * $wg[$i];
        $tw += $wg[$i];
    }
    $fg = $ts / $tw;
    $thr = 10;
    $lt = "";
    if ($fg >= 16) {
        $lt = "A";
    } elseif ($fg >= 14) {
        $lt = "B";
    } elseif ($fg >= 12) {
        $lt = "C";
    } elseif ($fg >= $thr) {
        $lt = "D";
    } else {
        $lt = "F";
    }
    $p = $fg >= $thr;
    return [$fg, $lt, $p];
}

$r = prc([15, 12, 18, 9], [2, 3, 4, 1]);
echo $r[0] . " " . $r[1] . " " . $r[2] . "\n";
