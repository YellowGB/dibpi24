using System;
using System.Collections.Generic;
using System.Linq;

/*
 * SOLID refactoring of the pizza order processor.
 *
 * S - Single Responsibility: each class handles exactly one concern.
 * O - Open/Closed: new discount types or delivery zones can be added
 *     without modifying existing classes.
 * L - Liskov Substitution: all discount strategies are interchangeable
 *     through the IDiscountStrategy interface.
 * I - Interface Segregation: small, focused interfaces instead of one
 *     large contract.
 * D - Dependency Inversion: OrderProcessor depends on abstractions
 *     (interfaces), not concrete implementations.
 */


// ──────────────────────────────────────────────
// Interfaces
// ──────────────────────────────────────────────

interface ICustomerValidator
{
    string Validate(string name, string phone, string address);
}

interface IPriceCalculator
{
    double CalculateSubtotal(string[] items);
}

interface IDiscountStrategy
{
    (double discountedSubtotal, double discountAmount) Apply(double subtotal, string code);
}

interface IDeliveryFeeCalculator
{
    (double? fee, string error) Calculate(double distance);
}

interface ITaxCalculator
{
    double Calculate(double amount);
}

interface IInvoiceFormatter
{
    string Format(
        string name, string phone, string address, string[] items,
        double discountAmount, string discountCode,
        double deliveryFee, double tax, double total);
}


// ──────────────────────────────────────────────
// Implementations
// ──────────────────────────────────────────────

class SimpleCustomerValidator : ICustomerValidator
{
    private readonly int _minPhoneLength;

    public SimpleCustomerValidator(int minPhoneLength = 10)
    {
        _minPhoneLength = minPhoneLength;
    }

    public string Validate(string name, string phone, string address)
    {
        if (string.IsNullOrEmpty(name))
            return "Customer name is required.";

        if (phone.Length < _minPhoneLength)
            return $"Phone number must be at least {_minPhoneLength} characters.";

        if (string.IsNullOrEmpty(address))
            return "Delivery address is required.";

        return null;
    }
}


class MenuPriceCalculator : IPriceCalculator
{
    private readonly Dictionary<string, double> _menuPrices;

    public MenuPriceCalculator(Dictionary<string, double> menuPrices)
    {
        _menuPrices = menuPrices;
    }

    public double CalculateSubtotal(string[] items)
    {
        double subtotal = 0.0;

        foreach (string item in items)
        {
            if (_menuPrices.ContainsKey(item))
                subtotal += _menuPrices[item];
        }

        return subtotal;
    }
}


class CodeBasedDiscountStrategy : IDiscountStrategy
{
    private readonly Dictionary<string, (string type, double value, double minimum)> _discountCodes;

    public CodeBasedDiscountStrategy(Dictionary<string, (string type, double value, double minimum)> discountCodes)
    {
        _discountCodes = discountCodes;
    }

    public (double discountedSubtotal, double discountAmount) Apply(double subtotal, string code)
    {
        if (!_discountCodes.ContainsKey(code))
            return (subtotal, 0.0);

        var discount = _discountCodes[code];

        if (subtotal < discount.minimum)
            return (subtotal, 0.0);

        double discountAmount = discount.type == "percent"
            ? subtotal * discount.value
            : discount.value;

        return (subtotal - discountAmount, discountAmount);
    }
}


class ZoneBasedDeliveryFeeCalculator : IDeliveryFeeCalculator
{
    private readonly (int maxDistance, double fee)[] _zones;
    private readonly int _maxDistance;

    public ZoneBasedDeliveryFeeCalculator((int maxDistance, double fee)[] zones, int maxDistance)
    {
        _zones = zones;
        _maxDistance = maxDistance;
    }

    public (double? fee, string error) Calculate(double distance)
    {
        if (distance > _maxDistance)
            return (null, $"Delivery distance exceeds maximum of {_maxDistance} km.");

        foreach (var zone in _zones)
        {
            if (distance <= zone.maxDistance)
                return (zone.fee, null);
        }

        return (null, "Could not determine delivery fee.");
    }
}


class PercentageTaxCalculator : ITaxCalculator
{
    private readonly double _taxRate;

    public PercentageTaxCalculator(double taxRate)
    {
        _taxRate = taxRate;
    }

    public double Calculate(double amount)
    {
        return Math.Round(amount * _taxRate, 2);
    }
}


class TextInvoiceFormatter : IInvoiceFormatter
{
    private readonly double _taxRate;

    public TextInvoiceFormatter(double taxRate)
    {
        _taxRate = taxRate;
    }

    public string Format(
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
        invoice += $"Tax ({_taxRate * 100}%): ${tax:F2}\n";
        invoice += $"Total: ${total:F2}\n";
        invoice += "=============\n";

        return invoice;
    }
}


// ──────────────────────────────────────────────
// Orchestrator
// ──────────────────────────────────────────────

class OrderProcessor
{
    private readonly ICustomerValidator _validator;
    private readonly IPriceCalculator _priceCalculator;
    private readonly IDiscountStrategy _discountStrategy;
    private readonly IDeliveryFeeCalculator _deliveryFeeCalculator;
    private readonly ITaxCalculator _taxCalculator;
    private readonly IInvoiceFormatter _invoiceFormatter;

    public OrderProcessor(
        ICustomerValidator validator,
        IPriceCalculator priceCalculator,
        IDiscountStrategy discountStrategy,
        IDeliveryFeeCalculator deliveryFeeCalculator,
        ITaxCalculator taxCalculator,
        IInvoiceFormatter invoiceFormatter)
    {
        _validator = validator;
        _priceCalculator = priceCalculator;
        _discountStrategy = discountStrategy;
        _deliveryFeeCalculator = deliveryFeeCalculator;
        _taxCalculator = taxCalculator;
        _invoiceFormatter = invoiceFormatter;
    }

    public string Process(
        string name, string phone, string address,
        string[] items, string discountCode, double deliveryDistance)
    {
        string validationError = _validator.Validate(name, phone, address);
        if (validationError != null)
            return $"Validation error: {validationError}";

        double subtotal = _priceCalculator.CalculateSubtotal(items);
        if (subtotal == 0.0)
            return "Order error: no valid items in the order.";

        var (discountedSubtotal, discountAmount) = _discountStrategy.Apply(subtotal, discountCode);

        var (deliveryFee, deliveryError) = _deliveryFeeCalculator.Calculate(deliveryDistance);
        if (deliveryError != null)
            return $"Delivery error: {deliveryError}";

        double taxableAmount = discountedSubtotal + deliveryFee.Value;
        double tax = _taxCalculator.Calculate(taxableAmount);
        double total = Math.Round(taxableAmount + tax, 2);

        return _invoiceFormatter.Format(
            name, phone, address, items,
            discountAmount, discountCode,
            deliveryFee.Value, tax, total
        );
    }
}


// ──────────────────────────────────────────────
// Wiring & execution
// ──────────────────────────────────────────────

class Program
{
    static void Main()
    {
        double taxRate = 0.13;

        var menuPrices = new Dictionary<string, double>
        {
            { "pizza_s", 8.99 }, { "pizza_m", 12.99 }, { "pizza_l", 15.99 },
            { "topping", 1.50 }, { "drink_s", 1.99 },  { "drink_l", 2.99 },
            { "fries",   3.99 }, { "salad",   5.49 },
        };

        var discountCodes = new Dictionary<string, (string type, double value, double minimum)>
        {
            { "SAVE10", ("percent", 0.10, 20) },
            { "SAVE20", ("percent", 0.20, 40) },
            { "FLAT5",  ("flat",    5.00, 15) },
        };

        var deliveryZones = new (int maxDistance, double fee)[]
        {
            (5,  2.99),
            (15, 5.99),
            (30, 8.99),
        };

        var processor = new OrderProcessor(
            new SimpleCustomerValidator(),
            new MenuPriceCalculator(menuPrices),
            new CodeBasedDiscountStrategy(discountCodes),
            new ZoneBasedDeliveryFeeCalculator(deliveryZones, 30),
            new PercentageTaxCalculator(taxRate),
            new TextInvoiceFormatter(taxRate)
        );

        string result = processor.Process(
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
