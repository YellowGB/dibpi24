<?php

const TAX_RATE = 0.13;
const MIN_PHONE_LENGTH = 10;
const MAX_DELIVERY_DISTANCE = 30;

const MENU_PRICES = [
    "pizza_s" => 8.99,
    "pizza_m" => 12.99,
    "pizza_l" => 15.99,
    "topping" => 1.50,
    "drink_s" => 1.99,
    "drink_l" => 2.99,
    "fries"   => 3.99,
    "salad"   => 5.49,
];

const DISCOUNT_CODES = [
    "SAVE10" => ["type" => "percent", "value" => 0.10, "minimum" => 20],
    "SAVE20" => ["type" => "percent", "value" => 0.20, "minimum" => 40],
    "FLAT5"  => ["type" => "flat",    "value" => 5.00, "minimum" => 15],
];

const DELIVERY_ZONES = [
    ["maxDistance" => 5,  "fee" => 2.99],
    ["maxDistance" => 15, "fee" => 5.99],
    ["maxDistance" => 30, "fee" => 8.99],
];


function validateCustomerInfo(string $name, string $phone, string $address): ?string
{
    if (empty($name)) {
        return "Customer name is required.";
    }

    if (strlen($phone) < MIN_PHONE_LENGTH) {
        return "Phone number must be at least " . MIN_PHONE_LENGTH . " characters.";
    }

    if (empty($address)) {
        return "Delivery address is required.";
    }

    return null;
}


function calculateItemsSubtotal(array $items): float
{
    $subtotal = 0.0;

    foreach ($items as $item) {
        if (isset(MENU_PRICES[$item])) {
            $subtotal += MENU_PRICES[$item];
        }
    }

    return $subtotal;
}


function applyDiscount(float $subtotal, string $discountCode): array
{
    if (!isset(DISCOUNT_CODES[$discountCode])) {
        return [$subtotal, 0.0];
    }

    $discount = DISCOUNT_CODES[$discountCode];

    if ($subtotal < $discount["minimum"]) {
        return [$subtotal, 0.0];
    }

    $discountAmount = ($discount["type"] === "percent")
        ? $subtotal * $discount["value"]
        : $discount["value"];

    return [$subtotal - $discountAmount, $discountAmount];
}


function calculateDeliveryFee(float $distance): array
{
    if ($distance > MAX_DELIVERY_DISTANCE) {
        return [null, "Delivery distance exceeds maximum of " . MAX_DELIVERY_DISTANCE . " km."];
    }

    foreach (DELIVERY_ZONES as $zone) {
        if ($distance <= $zone["maxDistance"]) {
            return [$zone["fee"], null];
        }
    }

    return [null, "Could not determine delivery fee."];
}


function calculateTax(float $amount): float
{
    return round($amount * TAX_RATE, 2);
}


function formatInvoice(
    string $name,
    string $phone,
    string $address,
    array $items,
    float $discountAmount,
    string $discountCode,
    float $deliveryFee,
    float $tax,
    float $total
): string {
    $invoice  = "=== ORDER ===\n";
    $invoice .= "Customer: $name\n";
    $invoice .= "Phone: $phone\n";
    $invoice .= "Address: $address\n";
    $invoice .= "Items: " . implode(", ", $items) . "\n";

    if ($discountAmount > 0) {
        $invoice .= "Discount ($discountCode): -$" . number_format($discountAmount, 2) . "\n";
    }

    $invoice .= "Delivery fee: $" . number_format($deliveryFee, 2) . "\n";
    $invoice .= "Tax (" . (TAX_RATE * 100) . "%): $" . number_format($tax, 2) . "\n";
    $invoice .= "Total: $" . number_format($total, 2) . "\n";
    $invoice .= "=============\n";

    return $invoice;
}


function processOrder(
    string $name,
    string $phone,
    string $address,
    array $items,
    string $discountCode,
    float $deliveryDistance
): string {
    $validationError = validateCustomerInfo($name, $phone, $address);
    if ($validationError !== null) {
        return "Validation error: $validationError";
    }

    $subtotal = calculateItemsSubtotal($items);
    if ($subtotal === 0.0) {
        return "Order error: no valid items in the order.";
    }

    [$discountedSubtotal, $discountAmount] = applyDiscount($subtotal, $discountCode);

    [$deliveryFee, $deliveryError] = calculateDeliveryFee($deliveryDistance);
    if ($deliveryError !== null) {
        return "Delivery error: $deliveryError";
    }

    $taxableAmount = $discountedSubtotal + $deliveryFee;
    $tax = calculateTax($taxableAmount);
    $total = round($taxableAmount + $tax, 2);

    return formatInvoice(
        $name,
        $phone,
        $address,
        $items,
        $discountAmount,
        $discountCode,
        $deliveryFee,
        $tax,
        $total
    );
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
