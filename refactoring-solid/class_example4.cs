using System;
using System.Collections.Generic;

class OrderProcessor
{
    const double TaxRate = 0.13;
    const int MinPhoneLength = 10;
    const int MaxDeliveryDistance = 30;

    readonly Dictionary<string, double> MenuPrices = new Dictionary<string, double>
    {
        { "pizza_s", 8.99 },
        { "pizza_m", 12.99 },
        { "pizza_l", 15.99 },
        { "topping", 1.50 },
        { "drink_s", 1.99 },
        { "drink_l", 2.99 },
        { "fries",   3.99 },
        { "salad",   5.49 },
    };

    readonly Dictionary<string, (string type, double value, double minimum)> DiscountCodes =
        new Dictionary<string, (string, double, double)>
    {
        { "SAVE10", ("percent", 0.10, 20) },
        { "SAVE20", ("percent", 0.20, 40) },
        { "FLAT5",  ("flat",    5.00, 15) },
    };

    readonly (int maxDistance, double fee)[] DeliveryZones =
    {
        (5,  2.99),
        (15, 5.99),
        (30, 8.99),
    };

    public string ValidateCustomerInfo(string name, string phone, string address)
    {
        if (string.IsNullOrEmpty(name))
            return "Customer name is required.";

        if (phone.Length < MinPhoneLength)
            return $"Phone number must be at least {MinPhoneLength} characters.";

        if (string.IsNullOrEmpty(address))
            return "Delivery address is required.";

        return null;
    }

    public double CalculateItemsSubtotal(string[] items)
    {
        double subtotal = 0.0;

        foreach (string item in items)
        {
            if (MenuPrices.ContainsKey(item))
                subtotal += MenuPrices[item];
        }

        return subtotal;
    }

    public (double discountedSubtotal, double discountAmount) ApplyDiscount(double subtotal, string discountCode)
    {
        if (!DiscountCodes.ContainsKey(discountCode))
            return (subtotal, 0.0);

        var discount = DiscountCodes[discountCode];

        if (subtotal < discount.minimum)
            return (subtotal, 0.0);

        double discountAmount = discount.type == "percent"
            ? subtotal * discount.value
            : discount.value;

        return (subtotal - discountAmount, discountAmount);
    }

    public (double? fee, string error) CalculateDeliveryFee(double distance)
    {
        if (distance > MaxDeliveryDistance)
            return (null, $"Delivery distance exceeds maximum of {MaxDeliveryDistance} km.");

        foreach (var zone in DeliveryZones)
        {
            if (distance <= zone.maxDistance)
                return (zone.fee, null);
        }

        return (null, "Could not determine delivery fee.");
    }

    public double CalculateTax(double amount)
    {
        return Math.Round(amount * TaxRate, 2);
    }

    public string FormatInvoice(
        string name, string phone, string address, string[] items,
        double discountAmount, string discountCode,
        double deliveryFee, double tax, double total)
    {
        string invoice = "=== ORDER ===\n";
        invoice += $"Customer: {name}\n";
        invoice += $"Phone: {phone}\n";
        invoice += $"Address: {address}\n";
        invoice += $"Items: {string.Join(", ", items)}\n";

        if (discountAmount > 0)
            invoice += $"Discount ({discountCode}): -${discountAmount:F2}\n";

        invoice += $"Delivery fee: ${deliveryFee:F2}\n";
        invoice += $"Tax ({TaxRate * 100}%): ${tax:F2}\n";
        invoice += $"Total: ${total:F2}\n";
        invoice += "=============\n";

        return invoice;
    }

    public string ProcessOrder(
        string name, string phone, string address,
        string[] items, string discountCode, double deliveryDistance)
    {
        string validationError = ValidateCustomerInfo(name, phone, address);
        if (validationError != null)
            return $"Validation error: {validationError}";

        double subtotal = CalculateItemsSubtotal(items);
        if (subtotal == 0.0)
            return "Order error: no valid items in the order.";

        var (discountedSubtotal, discountAmount) = ApplyDiscount(subtotal, discountCode);

        var (deliveryFee, deliveryError) = CalculateDeliveryFee(deliveryDistance);
        if (deliveryError != null)
            return $"Delivery error: {deliveryError}";

        double taxableAmount = discountedSubtotal + deliveryFee.Value;
        double tax = CalculateTax(taxableAmount);
        double total = Math.Round(taxableAmount + tax, 2);

        return FormatInvoice(
            name, phone, address, items,
            discountAmount, discountCode,
            deliveryFee.Value, tax, total
        );
    }
}

class Program
{
    static void Main()
    {
        OrderProcessor processor = new OrderProcessor();
        string result = processor.ProcessOrder(
            "John Doe",
            "5141234567",
            "123 Main St",
            new string[] { "pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries" },
            "SAVE10",
            8
        );
        Console.WriteLine(result);
    }
}
