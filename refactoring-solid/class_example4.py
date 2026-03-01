class OrderProcessor:

    TAX_RATE = 0.13
    MIN_PHONE_LENGTH = 10
    MAX_DELIVERY_DISTANCE = 30

    MENU_PRICES = {
        "pizza_s": 8.99,
        "pizza_m": 12.99,
        "pizza_l": 15.99,
        "topping": 1.50,
        "drink_s": 1.99,
        "drink_l": 2.99,
        "fries":   3.99,
        "salad":   5.49,
    }

    DISCOUNT_CODES = {
        "SAVE10": {"type": "percent", "value": 0.10, "minimum": 20},
        "SAVE20": {"type": "percent", "value": 0.20, "minimum": 40},
        "FLAT5":  {"type": "flat",    "value": 5.00, "minimum": 15},
    }

    DELIVERY_ZONES = [
        {"max_distance": 5,  "fee": 2.99},
        {"max_distance": 15, "fee": 5.99},
        {"max_distance": 30, "fee": 8.99},
    ]

    def validate_customer_info(self, name, phone, address):
        if not name:
            return "Customer name is required."

        if len(phone) < self.MIN_PHONE_LENGTH:
            return f"Phone number must be at least {self.MIN_PHONE_LENGTH} characters."

        if not address:
            return "Delivery address is required."

        return None

    def calculate_items_subtotal(self, items):
        subtotal = 0.0

        for item in items:
            subtotal += self.MENU_PRICES.get(item, 0.0)

        return subtotal

    def apply_discount(self, subtotal, discount_code):
        if discount_code not in self.DISCOUNT_CODES:
            return subtotal, 0.0

        discount = self.DISCOUNT_CODES[discount_code]

        if subtotal < discount["minimum"]:
            return subtotal, 0.0

        if discount["type"] == "percent":
            discount_amount = subtotal * discount["value"]
        else:
            discount_amount = discount["value"]

        return subtotal - discount_amount, discount_amount

    def calculate_delivery_fee(self, distance):
        if distance > self.MAX_DELIVERY_DISTANCE:
            return None, f"Delivery distance exceeds maximum of {self.MAX_DELIVERY_DISTANCE} km."

        for zone in self.DELIVERY_ZONES:
            if distance <= zone["max_distance"]:
                return zone["fee"], None

        return None, "Could not determine delivery fee."

    def calculate_tax(self, amount):
        return round(amount * self.TAX_RATE, 2)

    def format_invoice(self, name, phone, address, items, discount_amount, discount_code, delivery_fee, tax, total):
        invoice = "=== ORDER ===\n"
        invoice += f"Customer: {name}\n"
        invoice += f"Phone: {phone}\n"
        invoice += f"Address: {address}\n"
        invoice += f"Items: {', '.join(items)}\n"

        if discount_amount > 0:
            invoice += f"Discount ({discount_code}): -${discount_amount:.2f}\n"

        invoice += f"Delivery fee: ${delivery_fee:.2f}\n"
        invoice += f"Tax ({self.TAX_RATE * 100}%): ${tax:.2f}\n"
        invoice += f"Total: ${total:.2f}\n"
        invoice += "=============\n"

        return invoice

    def process_order(self, name, phone, address, items, discount_code, delivery_distance):
        validation_error = self.validate_customer_info(name, phone, address)
        if validation_error is not None:
            return f"Validation error: {validation_error}"

        subtotal = self.calculate_items_subtotal(items)
        if subtotal == 0.0:
            return "Order error: no valid items in the order."

        discounted_subtotal, discount_amount = self.apply_discount(subtotal, discount_code)

        delivery_fee, delivery_error = self.calculate_delivery_fee(delivery_distance)
        if delivery_error is not None:
            return f"Delivery error: {delivery_error}"

        taxable_amount = discounted_subtotal + delivery_fee
        tax = self.calculate_tax(taxable_amount)
        total = round(taxable_amount + tax, 2)

        return self.format_invoice(
            name, phone, address, items,
            discount_amount, discount_code,
            delivery_fee, tax, total,
        )


processor = OrderProcessor()
result = processor.process_order(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
)
print(result)
