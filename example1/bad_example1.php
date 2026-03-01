<?php

function battle()
{
    return (($a = rand(2, 14)) == ($b = rand(2, 14)) ? "Draw" : ($a > $b ? "Player 1 wins" : "Player 2 wins")) . ": " . ($a <= 10 ? $a : ($a == 11 ? "Jack" : ($a == 12 ? "Queen" : ($a == 13 ? "King" : "Ace")))) . " vs " . ($b <= 10 ? $b : ($b == 11 ? "Jack" : ($b == 12 ? "Queen" : ($b == 13 ? "King" : "Ace"))));
}

echo battle() . "\n";
echo battle() . "\n";
echo battle() . "\n";
