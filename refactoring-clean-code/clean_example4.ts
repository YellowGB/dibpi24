const TAX_RATE = 0.13;
const MIN_PHONE_LENGTH = 10;
const MAX_DELIVERY_DISTANCE = 30;

const MENU_PRICES: Record<string, number> = {
    "pizza_s": 8.99,
    "pizza_m": 12.99,
    "pizza_l": 15.99,
    "topping": 1.50,
    "drink_s": 1.99,
    "drink_l": 2.99,
    "fries":   3.99,
    "salad":   5.49,
};

const DISCOUNT_CODES: Record<string, { type: string; value: number; minimum: number }> = {
    "SAVE10": { type: "percent", value: 0.10, minimum: 20 },
    "SAVE20": { type: "percent", value: 0.20, minimum: 40 },
    "FLAT5":  { type: "flat",    value: 5.00, minimum: 15 },
};

const DELIVERY_ZONES = [
    { maxDistance: 5,  fee: 2.99 },
    { maxDistance: 15, fee: 5.99 },
    { maxDistance: 30, fee: 8.99 },
];


function validateCustomerInfo(name: string, phone: string, address: string): string | null {
    if (!name) {
        return "Customer name is required.";
    }

    if (phone.length < MIN_PHONE_LENGTH) {
        return `Phone number must be at least ${MIN_PHONE_LENGTH} characters.`;
    }

    if (!address) {
        return "Delivery address is required.";
    }

    return null;
}


function calculateItemsSubtotal(items: string[]): number {
    let subtotal = 0.0;

    for (const item of items) {
        subtotal += MENU_PRICES[item] ?? 0;
    }

    return subtotal;
}


function applyDiscount(subtotal: number, discountCode: string): [number, number] {
    const discount = DISCOUNT_CODES[discountCode];

    if (!discount || subtotal < discount.minimum) {
        return [subtotal, 0];
    }

    const discountAmount = discount.type === "percent"
        ? subtotal * discount.value
        : discount.value;

    return [subtotal - discountAmount, discountAmount];
}


function calculateDeliveryFee(distance: number): [number | null, string | null] {
    if (distance > MAX_DELIVERY_DISTANCE) {
        return [null, `Delivery distance exceeds maximum of ${MAX_DELIVERY_DISTANCE} km.`];
    }

    for (const zone of DELIVERY_ZONES) {
        if (distance <= zone.maxDistance) {
            return [zone.fee, null];
        }
    }

    return [null, "Could not determine delivery fee."];
}


function calculateTax(amount: number): number {
    return Math.round(amount * TAX_RATE * 100) / 100;
}


function formatInvoice(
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
    invoice += `Tax (${TAX_RATE * 100}%): $${tax.toFixed(2)}\n`;
    invoice += `Total: $${total.toFixed(2)}\n`;
    invoice += "=============\n";

    return invoice;
}


function processOrder(
    name: string,
    phone: string,
    address: string,
    items: string[],
    discountCode: string,
    deliveryDistance: number,
): string {
    const validationError = validateCustomerInfo(name, phone, address);
    if (validationError !== null) {
        return `Validation error: ${validationError}`;
    }

    const subtotal = calculateItemsSubtotal(items);
    if (subtotal === 0) {
        return "Order error: no valid items in the order.";
    }

    const [discountedSubtotal, discountAmount] = applyDiscount(subtotal, discountCode);

    const [deliveryFee, deliveryError] = calculateDeliveryFee(deliveryDistance);
    if (deliveryError !== null) {
        return `Delivery error: ${deliveryError}`;
    }

    const taxableAmount = discountedSubtotal + deliveryFee!;
    const tax = calculateTax(taxableAmount);
    const total = Math.round((taxableAmount + tax) * 100) / 100;

    return formatInvoice(
        name, phone, address, items,
        discountAmount, discountCode,
        deliveryFee!, tax, total,
    );
}


const orderResult = processOrder(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
);
console.log(orderResult);
