<?php

// process the order
function processOrder($name, $phone, $addr, $items, $code, $dist)
{
    // check the name
    if ($name == "" || $name == null) {
        return "error";
    }

    // check the phone
    if (strlen($phone) < 10) {
        return "error";
    }

    // check the address
    if ($addr == "" || $addr == null) {
        return "error";
    }

    $total = 0;

    for ($i = 0; $i < count($items); $i++) {
        if ($items[$i] == "pizza_s") {
            $total += 8.99;
        } elseif ($items[$i] == "pizza_m") {
            $total += 12.99;
        } elseif ($items[$i] == "pizza_l") {
            $total += 15.99;
        } elseif ($items[$i] == "topping") {
            $total += 1.50;
        } elseif ($items[$i] == "drink_s") {
            $total += 1.99;
        } elseif ($items[$i] == "drink_l") {
            $total += 2.99;
        } elseif ($items[$i] == "fries") {
            $total += 3.99;
        } elseif ($items[$i] == "salad") {
            $total += 5.49;
        } else {
            $total += 0;
        }
    }

    if ($total == 0) {
        return "error";
    }

    // apply discount
    $disc = 0;
    if ($code == "SAVE10") {
        if ($total >= 20) {
            $disc = $total * 0.10;
            $total = $total - $disc;
        }
    } elseif ($code == "SAVE20") {
        if ($total >= 40) {
            $disc = $total * 0.20;
            $total = $total - $disc;
        }
    } elseif ($code == "FLAT5") {
        if ($total >= 15) {
            $disc = 5;
            $total = $total - $disc;
        }
    }

    // delivery
    $fee = 0;
    if ($dist <= 5) {
        $fee = 2.99;
    } elseif ($dist <= 15) {
        $fee = 5.99;
    } elseif ($dist <= 30) {
        $fee = 8.99;
    } else {
        return "error";
    }
    $total += $fee;

    // tax
    $tax = $total * 0.13;
    $total += $tax;

    $total = round($total, 2);

    // build invoice
    $inv = "=== ORDER ===\n";
    $inv .= "Customer: " . $name . "\n";
    $inv .= "Phone: " . $phone . "\n";
    $inv .= "Address: " . $addr . "\n";
    $inv .= "Items: ";
    for ($i = 0; $i < count($items); $i++) {
        $inv .= $items[$i];
        if ($i < count($items) - 1) {
            $inv .= ", ";
        }
    }
    $inv .= "\n";
    if ($disc > 0) {
        $inv .= "Discount (" . $code . "): -$" . number_format($disc, 2) . "\n";
    }
    $inv .= "Delivery fee: $" . number_format($fee, 2) . "\n";
    $inv .= "Tax (13%): $" . number_format($tax, 2) . "\n";
    $inv .= "Total: $" . number_format($total, 2) . "\n";
    $inv .= "=============\n";

    return $inv;
}

$result = processOrder(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8
);
echo $result;
