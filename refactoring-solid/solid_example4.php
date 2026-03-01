<?php

namespace Solid;

/**
 * SOLID refactoring of the pizza order processor.
 *
 * S - Single Responsibility: each class handles exactly one concern.
 * O - Open/Closed: new discount types or delivery zones can be added
 *     without modifying existing classes.
 * L - Liskov Substitution: all discount strategies are interchangeable
 *     through the DiscountStrategy interface.
 * I - Interface Segregation: small, focused interfaces instead of one
 *     large contract.
 * D - Dependency Inversion: OrderProcessor depends on abstractions
 *     (interfaces), not concrete implementations.
 */


// ──────────────────────────────────────────────
// Interfaces
// ──────────────────────────────────────────────

interface CustomerValidator
{
    public function validate(string $name, string $phone, string $address): ?string;
}

interface PriceCalculator
{
    public function calculateSubtotal(array $items): float;
}

interface DiscountStrategy
{
    public function apply(float $subtotal, string $code): array;
}

interface DeliveryFeeCalculator
{
    public function calculate(float $distance): array;
}

interface TaxCalculator
{
    public function calculate(float $amount): float;
}

interface InvoiceFormatter
{
    public function format(
        string $name,
        string $phone,
        string $address,
        array $items,
        float $discountAmount,
        string $discountCode,
        float $deliveryFee,
        float $tax,
        float $total
    ): string;
}


// ──────────────────────────────────────────────
// Implementations
// ──────────────────────────────────────────────

class SimpleCustomerValidator implements CustomerValidator
{
    private int $minPhoneLength;

    public function __construct(int $minPhoneLength = 10)
    {
        $this->minPhoneLength = $minPhoneLength;
    }

    public function validate(string $name, string $phone, string $address): ?string
    {
        if (empty($name)) {
            return "Customer name is required.";
        }

        if (strlen($phone) < $this->minPhoneLength) {
            return "Phone number must be at least {$this->minPhoneLength} characters.";
        }

        if (empty($address)) {
            return "Delivery address is required.";
        }

        return null;
    }
}


class MenuPriceCalculator implements PriceCalculator
{
    private array $menuPrices;

    public function __construct(array $menuPrices)
    {
        $this->menuPrices = $menuPrices;
    }

    public function calculateSubtotal(array $items): float
    {
        $subtotal = 0.0;

        foreach ($items as $item) {
            if (isset($this->menuPrices[$item])) {
                $subtotal += $this->menuPrices[$item];
            }
        }

        return $subtotal;
    }
}


class CodeBasedDiscountStrategy implements DiscountStrategy
{
    private array $discountCodes;

    public function __construct(array $discountCodes)
    {
        $this->discountCodes = $discountCodes;
    }

    public function apply(float $subtotal, string $code): array
    {
        if (!isset($this->discountCodes[$code])) {
            return [$subtotal, 0.0];
        }

        $discount = $this->discountCodes[$code];

        if ($subtotal < $discount["minimum"]) {
            return [$subtotal, 0.0];
        }

        $discountAmount = ($discount["type"] === "percent")
            ? $subtotal * $discount["value"]
            : $discount["value"];

        return [$subtotal - $discountAmount, $discountAmount];
    }
}


class ZoneBasedDeliveryFeeCalculator implements DeliveryFeeCalculator
{
    private array $zones;
    private float $maxDistance;

    public function __construct(array $zones, float $maxDistance)
    {
        $this->zones = $zones;
        $this->maxDistance = $maxDistance;
    }

    public function calculate(float $distance): array
    {
        if ($distance > $this->maxDistance) {
            return [null, "Delivery distance exceeds maximum of {$this->maxDistance} km."];
        }

        foreach ($this->zones as $zone) {
            if ($distance <= $zone["maxDistance"]) {
                return [$zone["fee"], null];
            }
        }

        return [null, "Could not determine delivery fee."];
    }
}


class PercentageTaxCalculator implements TaxCalculator
{
    private float $taxRate;

    public function __construct(float $taxRate)
    {
        $this->taxRate = $taxRate;
    }

    public function calculate(float $amount): float
    {
        return round($amount * $this->taxRate, 2);
    }

    public function getRate(): float
    {
        return $this->taxRate;
    }
}


class TextInvoiceFormatter implements InvoiceFormatter
{
    private float $taxRate;

    public function __construct(float $taxRate)
    {
        $this->taxRate = $taxRate;
    }

    public function format(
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
        $invoice .= "Tax (" . ($this->taxRate * 100) . "%): $" . number_format($tax, 2) . "\n";
        $invoice .= "Total: $" . number_format($total, 2) . "\n";
        $invoice .= "=============\n";

        return $invoice;
    }
}


// ──────────────────────────────────────────────
// Orchestrator
// ──────────────────────────────────────────────

class OrderProcessor
{
    private CustomerValidator $validator;
    private PriceCalculator $priceCalculator;
    private DiscountStrategy $discountStrategy;
    private DeliveryFeeCalculator $deliveryFeeCalculator;
    private TaxCalculator $taxCalculator;
    private InvoiceFormatter $invoiceFormatter;

    public function __construct(
        CustomerValidator $validator,
        PriceCalculator $priceCalculator,
        DiscountStrategy $discountStrategy,
        DeliveryFeeCalculator $deliveryFeeCalculator,
        TaxCalculator $taxCalculator,
        InvoiceFormatter $invoiceFormatter
    ) {
        $this->validator = $validator;
        $this->priceCalculator = $priceCalculator;
        $this->discountStrategy = $discountStrategy;
        $this->deliveryFeeCalculator = $deliveryFeeCalculator;
        $this->taxCalculator = $taxCalculator;
        $this->invoiceFormatter = $invoiceFormatter;
    }

    public function process(
        string $name,
        string $phone,
        string $address,
        array $items,
        string $discountCode,
        float $deliveryDistance
    ): string {
        $validationError = $this->validator->validate($name, $phone, $address);
        if ($validationError !== null) {
            return "Validation error: $validationError";
        }

        $subtotal = $this->priceCalculator->calculateSubtotal($items);
        if ($subtotal === 0.0) {
            return "Order error: no valid items in the order.";
        }

        [$discountedSubtotal, $discountAmount] = $this->discountStrategy->apply($subtotal, $discountCode);

        [$deliveryFee, $deliveryError] = $this->deliveryFeeCalculator->calculate($deliveryDistance);
        if ($deliveryError !== null) {
            return "Delivery error: $deliveryError";
        }

        $taxableAmount = $discountedSubtotal + $deliveryFee;
        $tax = $this->taxCalculator->calculate($taxableAmount);
        $total = round($taxableAmount + $tax, 2);

        return $this->invoiceFormatter->format(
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


// ──────────────────────────────────────────────
// Wiring & execution
// ──────────────────────────────────────────────

$taxRate = 0.13;

$menuPrices = [
    "pizza_s" => 8.99,
    "pizza_m" => 12.99,
    "pizza_l" => 15.99,
    "topping" => 1.50,
    "drink_s" => 1.99,
    "drink_l" => 2.99,
    "fries"   => 3.99,
    "salad"   => 5.49,
];

$discountCodes = [
    "SAVE10" => ["type" => "percent", "value" => 0.10, "minimum" => 20],
    "SAVE20" => ["type" => "percent", "value" => 0.20, "minimum" => 40],
    "FLAT5"  => ["type" => "flat",    "value" => 5.00, "minimum" => 15],
];

$deliveryZones = [
    ["maxDistance" => 5,  "fee" => 2.99],
    ["maxDistance" => 15, "fee" => 5.99],
    ["maxDistance" => 30, "fee" => 8.99],
];

$processor = new OrderProcessor(
    new SimpleCustomerValidator(),
    new MenuPriceCalculator($menuPrices),
    new CodeBasedDiscountStrategy($discountCodes),
    new ZoneBasedDeliveryFeeCalculator($deliveryZones, 30),
    new PercentageTaxCalculator($taxRate),
    new TextInvoiceFormatter($taxRate),
);

$result = $processor->process(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8
);
echo $result;
