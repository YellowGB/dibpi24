<?php

function calc($a, $b, $c)
{
    $r = $b / 12 / 100;
    $n = $c * 12;
    $x = pow(1 + $r, $n);
    $res = $a * ($r * $x) / ($x - 1);
    $t = $res * $n;
    $d = $t - $a;
    return [$res, $t, $d];
}

$vals = calc(200000, 3.5, 25);
echo $vals[0] . "\n";
echo $vals[1] . "\n";
echo $vals[2] . "\n";
