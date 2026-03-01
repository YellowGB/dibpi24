class OrderProcessor {
    private readonly TAX_RATE = 0.13;
    private readonly MIN_PHONE_LENGTH = 10;
    private readonly MAX_DELIVERY_DISTANCE = 30;

    private readonly MENU_PRICES: Record<string, number> = {
        "pizza_s": 8.99,
        "pizza_m": 12.99,
        "pizza_l": 15.99,
        "topping": 1.50,
        "drink_s": 1.99,
        "drink_l": 2.99,
        "fries":   3.99,
        "salad":   5.49,
    };

    private readonly DISCOUNT_CODES: Record<string, { type: string; value: number; minimum: number }> = {
        "SAVE10": { type: "percent", value: 0.10, minimum: 20 },
        "SAVE20": { type: "percent", value: 0.20, minimum: 40 },
        "FLAT5":  { type: "flat",    value: 5.00, minimum: 15 },
    };

    private readonly DELIVERY_ZONES = [
        { maxDistance: 5,  fee: 2.99 },
        { maxDistance: 15, fee: 5.99 },
        { maxDistance: 30, fee: 8.99 },
    ];

    validateCustomerInfo(name: string, phone: string, address: string): string | null {
        if (!name) {
            return "Customer name is required.";
        }

        if (phone.length < this.MIN_PHONE_LENGTH) {
            return `Phone number must be at least ${this.MIN_PHONE_LENGTH} characters.`;
        }

        if (!address) {
            return "Delivery address is required.";
        }

        return null;
    }

    calculateItemsSubtotal(items: string[]): number {
        let subtotal = 0.0;

        for (const item of items) {
            subtotal += this.MENU_PRICES[item] ?? 0;
        }

        return subtotal;
    }

    applyDiscount(subtotal: number, discountCode: string): [number, number] {
        const discount = this.DISCOUNT_CODES[discountCode];

        if (!discount || subtotal < discount.minimum) {
            return [subtotal, 0];
        }

        const discountAmount = discount.type === "percent"
            ? subtotal * discount.value
            : discount.value;

        return [subtotal - discountAmount, discountAmount];
    }

    calculateDeliveryFee(distance: number): [number | null, string | null] {
        if (distance > this.MAX_DELIVERY_DISTANCE) {
            return [null, `Delivery distance exceeds maximum of ${this.MAX_DELIVERY_DISTANCE} km.`];
        }

        for (const zone of this.DELIVERY_ZONES) {
            if (distance <= zone.maxDistance) {
                return [zone.fee, null];
            }
        }

        return [null, "Could not determine delivery fee."];
    }

    calculateTax(amount: number): number {
        return Math.round(amount * this.TAX_RATE * 100) / 100;
    }

    formatInvoice(
        name: string,
        phone: string,
        address: string,
        items: string[],
        discountAmount: number,
        discountCode: string,
        deliveryFee: number,
        tax: number,
        total: number,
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
        invoice += `Tax (${this.TAX_RATE * 100}%): $${tax.toFixed(2)}\n`;
        invoice += `Total: $${total.toFixed(2)}\n`;
        invoice += "=============\n";

        return invoice;
    }

    processOrder(
        name: string,
        phone: string,
        address: string,
        items: string[],
        discountCode: string,
        deliveryDistance: number,
    ): string {
        const validationError = this.validateCustomerInfo(name, phone, address);
        if (validationError !== null) {
            return `Validation error: ${validationError}`;
        }

        const subtotal = this.calculateItemsSubtotal(items);
        if (subtotal === 0) {
            return "Order error: no valid items in the order.";
        }

        const [discountedSubtotal, discountAmount] = this.applyDiscount(subtotal, discountCode);

        const [deliveryFee, deliveryError] = this.calculateDeliveryFee(deliveryDistance);
        if (deliveryError !== null) {
            return `Delivery error: ${deliveryError}`;
        }

        const taxableAmount = discountedSubtotal + deliveryFee!;
        const tax = this.calculateTax(taxableAmount);
        const total = Math.round((taxableAmount + tax) * 100) / 100;

        return this.formatInvoice(
            name, phone, address, items,
            discountAmount, discountCode,
            deliveryFee!, tax, total,
        );
    }
}


const processor = new OrderProcessor();
const result = processor.processOrder(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
);
console.log(result);
