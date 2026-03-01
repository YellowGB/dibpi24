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

interface CustomerValidator {
    validate(name: string, phone: string, address: string): string | null;
}

interface PriceCalculator {
    calculateSubtotal(items: string[]): number;
}

interface DiscountStrategy {
    apply(subtotal: number, code: string): [number, number];
}

interface DeliveryFeeCalculator {
    calculate(distance: number): [number | null, string | null];
}

interface TaxCalculator {
    calculate(amount: number): number;
}

interface InvoiceFormatter {
    format(
        name: string, phone: string, address: string, items: string[],
        discountAmount: number, discountCode: string,
        deliveryFee: number, tax: number, total: number,
    ): string;
}


// ──────────────────────────────────────────────
// Implementations
// ──────────────────────────────────────────────

class SimpleCustomerValidator implements CustomerValidator {
    constructor(private readonly minPhoneLength: number = 10) {}

    validate(name: string, phone: string, address: string): string | null {
        if (!name) {
            return "Customer name is required.";
        }

        if (phone.length < this.minPhoneLength) {
            return `Phone number must be at least ${this.minPhoneLength} characters.`;
        }

        if (!address) {
            return "Delivery address is required.";
        }

        return null;
    }
}


class MenuPriceCalculator implements PriceCalculator {
    constructor(private readonly menuPrices: Record<string, number>) {}

    calculateSubtotal(items: string[]): number {
        let subtotal = 0.0;

        for (const item of items) {
            subtotal += this.menuPrices[item] ?? 0;
        }

        return subtotal;
    }
}


class CodeBasedDiscountStrategy implements DiscountStrategy {
    constructor(
        private readonly discountCodes: Record<string, { type: string; value: number; minimum: number }>,
    ) {}

    apply(subtotal: number, code: string): [number, number] {
        const discount = this.discountCodes[code];

        if (!discount || subtotal < discount.minimum) {
            return [subtotal, 0];
        }

        const discountAmount = discount.type === "percent"
            ? subtotal * discount.value
            : discount.value;

        return [subtotal - discountAmount, discountAmount];
    }
}


class ZoneBasedDeliveryFeeCalculator implements DeliveryFeeCalculator {
    constructor(
        private readonly zones: { maxDistance: number; fee: number }[],
        private readonly maxDistance: number,
    ) {}

    calculate(distance: number): [number | null, string | null] {
        if (distance > this.maxDistance) {
            return [null, `Delivery distance exceeds maximum of ${this.maxDistance} km.`];
        }

        for (const zone of this.zones) {
            if (distance <= zone.maxDistance) {
                return [zone.fee, null];
            }
        }

        return [null, "Could not determine delivery fee."];
    }
}


class PercentageTaxCalculator implements TaxCalculator {
    constructor(private readonly taxRate: number) {}

    calculate(amount: number): number {
        return Math.round(amount * this.taxRate * 100) / 100;
    }
}


class TextInvoiceFormatter implements InvoiceFormatter {
    constructor(private readonly taxRate: number) {}

    format(
        name: string, phone: string, address: string, items: string[],
        discountAmount: number, discountCode: string,
        deliveryFee: number, tax: number, total: number,
    ): string {
        let invoice = "=== ORDER ===\n";
        invoice += `Customer: ${name}\n`;
        invoice += `Phone: ${phone}\n`;
        invoice += `Address: ${address}\n`;
        invoice += `Items: ${items.join(", ")}\n`;

        if (discountAmount > 0) {
            invoice += `Discount (${discountCode}): -$${discountAmount.toFixed(2)}\n`;
        }

        invoice += `Delivery fee: $${deliveryFee.toFixed(2)}\n`;
        invoice += `Tax (${this.taxRate * 100}%): $${tax.toFixed(2)}\n`;
        invoice += `Total: $${total.toFixed(2)}\n`;
        invoice += "=============\n";

        return invoice;
    }
}


// ──────────────────────────────────────────────
// Orchestrator
// ──────────────────────────────────────────────

class OrderProcessor {
    constructor(
        private readonly validator: CustomerValidator,
        private readonly priceCalculator: PriceCalculator,
        private readonly discountStrategy: DiscountStrategy,
        private readonly deliveryFeeCalculator: DeliveryFeeCalculator,
        private readonly taxCalculator: TaxCalculator,
        private readonly invoiceFormatter: InvoiceFormatter,
    ) {}

    process(
        name: string, phone: string, address: string,
        items: string[], discountCode: string, deliveryDistance: number,
    ): string {
        const validationError = this.validator.validate(name, phone, address);
        if (validationError !== null) {
            return `Validation error: ${validationError}`;
        }

        const subtotal = this.priceCalculator.calculateSubtotal(items);
        if (subtotal === 0) {
            return "Order error: no valid items in the order.";
        }

        const [discountedSubtotal, discountAmount] = this.discountStrategy.apply(subtotal, discountCode);

        const [deliveryFee, deliveryError] = this.deliveryFeeCalculator.calculate(deliveryDistance);
        if (deliveryError !== null) {
            return `Delivery error: ${deliveryError}`;
        }

        const taxableAmount = discountedSubtotal + deliveryFee!;
        const tax = this.taxCalculator.calculate(taxableAmount);
        const total = Math.round((taxableAmount + tax) * 100) / 100;

        return this.invoiceFormatter.format(
            name, phone, address, items,
            discountAmount, discountCode,
            deliveryFee!, tax, total,
        );
    }
}


// ──────────────────────────────────────────────
// Wiring & execution
// ──────────────────────────────────────────────

const taxRate = 0.13;

const menuPrices: Record<string, number> = {
    "pizza_s": 8.99,  "pizza_m": 12.99, "pizza_l": 15.99,
    "topping": 1.50,  "drink_s": 1.99,  "drink_l": 2.99,
    "fries":   3.99,  "salad":   5.49,
};

const discountCodes = {
    "SAVE10": { type: "percent", value: 0.10, minimum: 20 },
    "SAVE20": { type: "percent", value: 0.20, minimum: 40 },
    "FLAT5":  { type: "flat",    value: 5.00, minimum: 15 },
};

const deliveryZones = [
    { maxDistance: 5,  fee: 2.99 },
    { maxDistance: 15, fee: 5.99 },
    { maxDistance: 30, fee: 8.99 },
];

const processor = new OrderProcessor(
    new SimpleCustomerValidator(),
    new MenuPriceCalculator(menuPrices),
    new CodeBasedDiscountStrategy(discountCodes),
    new ZoneBasedDeliveryFeeCalculator(deliveryZones, 30),
    new PercentageTaxCalculator(taxRate),
    new TextInvoiceFormatter(taxRate),
);

const result = processor.process(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
);
console.log(result);
