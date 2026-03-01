<?php

namespace CleanCode;

class OrderProcessor
{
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

    public function validateCustomerInfo(string $name, string $phone, string $address): ?string
    {
        if (empty($name)) {
            return "Customer name is required.";
        }

        if (strlen($phone) < self::MIN_PHONE_LENGTH) {
            return "Phone number must be at least " . self::MIN_PHONE_LENGTH . " characters.";
        }

        if (empty($address)) {
            return "Delivery address is required.";
        }

        return null;
    }

    public function calculateItemsSubtotal(array $items): float
    {
        $subtotal = 0.0;

        foreach ($items as $item) {
            if (isset(self::MENU_PRICES[$item])) {
                $subtotal += self::MENU_PRICES[$item];
            }
        }

        return $subtotal;
    }

    public function applyDiscount(float $subtotal, string $discountCode): array
    {
        if (!isset(self::DISCOUNT_CODES[$discountCode])) {
            return [$subtotal, 0.0];
        }

        $discount = self::DISCOUNT_CODES[$discountCode];

        if ($subtotal < $discount["minimum"]) {
            return [$subtotal, 0.0];
        }

        $discountAmount = ($discount["type"] === "percent")
            ? $subtotal * $discount["value"]
            : $discount["value"];

        return [$subtotal - $discountAmount, $discountAmount];
    }

    public function calculateDeliveryFee(float $distance): array
    {
        if ($distance > self::MAX_DELIVERY_DISTANCE) {
            return [null, "Delivery distance exceeds maximum of " . self::MAX_DELIVERY_DISTANCE . " km."];
        }

        foreach (self::DELIVERY_ZONES as $zone) {
            if ($distance <= $zone["maxDistance"]) {
                return [$zone["fee"], null];
            }
        }

        return [null, "Could not determine delivery fee."];
    }

    public function calculateTax(float $amount): float
    {
        return round($amount * self::TAX_RATE, 2);
    }

    public function formatInvoice(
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
        $invoice .= "Tax (" . (self::TAX_RATE * 100) . "%): $" . number_format($tax, 2) . "\n";
        $invoice .= "Total: $" . number_format($total, 2) . "\n";
        $invoice .= "=============\n";

        return $invoice;
    }

    public function processOrder(
        string $name,
        string $phone,
        string $address,
        array $items,
        string $discountCode,
        float $deliveryDistance
    ): string {
        $validationError = $this->validateCustomerInfo($name, $phone, $address);
        if ($validationError !== null) {
            return "Validation error: $validationError";
        }

        $subtotal = $this->calculateItemsSubtotal($items);
        if ($subtotal === 0.0) {
            return "Order error: no valid items in the order.";
        }

        [$discountedSubtotal, $discountAmount] = $this->applyDiscount($subtotal, $discountCode);

        [$deliveryFee, $deliveryError] = $this->calculateDeliveryFee($deliveryDistance);
        if ($deliveryError !== null) {
            return "Delivery error: $deliveryError";
        }

        $taxableAmount = $discountedSubtotal + $deliveryFee;
        $tax = $this->calculateTax($taxableAmount);
        $total = round($taxableAmount + $tax, 2);

        return $this->formatInvoice(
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
}


$processor = new OrderProcessor();
$result = $processor->processOrder(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8
);
echo $result;
