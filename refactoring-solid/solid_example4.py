"""
SOLID refactoring of the pizza order processor.

S - Single Responsibility: each class handles exactly one concern.
O - Open/Closed: new discount types or delivery zones can be added
    without modifying existing classes.
L - Liskov Substitution: all discount strategies are interchangeable
    through the DiscountStrategy base class.
I - Interface Segregation: small, focused abstract classes instead of
    one large contract.
D - Dependency Inversion: OrderProcessor depends on abstractions,
    not concrete implementations.
"""

from abc import ABC, abstractmethod


# ──────────────────────────────────────────────
# Abstractions
# ──────────────────────────────────────────────

class CustomerValidator(ABC):
    @abstractmethod
    def validate(self, name: str, phone: str, address: str) -> str | None:
        pass


class PriceCalculator(ABC):
    @abstractmethod
    def calculate_subtotal(self, items: list[str]) -> float:
        pass


class DiscountStrategy(ABC):
    @abstractmethod
    def apply(self, subtotal: float, code: str) -> tuple[float, float]:
        pass


class DeliveryFeeCalculator(ABC):
    @abstractmethod
    def calculate(self, distance: float) -> tuple[float | None, str | None]:
        pass


class TaxCalculator(ABC):
    @abstractmethod
    def calculate(self, amount: float) -> float:
        pass


class InvoiceFormatter(ABC):
    @abstractmethod
    def format(
        self, name: str, phone: str, address: str, items: list[str],
        discount_amount: float, discount_code: str,
        delivery_fee: float, tax: float, total: float,
    ) -> str:
        pass


# ──────────────────────────────────────────────
# Implementations
# ──────────────────────────────────────────────

class SimpleCustomerValidator(CustomerValidator):
    def __init__(self, min_phone_length: int = 10):
        self.min_phone_length = min_phone_length

    def validate(self, name: str, phone: str, address: str) -> str | None:
        if not name:
            return "Customer name is required."

        if len(phone) < self.min_phone_length:
            return f"Phone number must be at least {self.min_phone_length} characters."

        if not address:
            return "Delivery address is required."

        return None


class MenuPriceCalculator(PriceCalculator):
    def __init__(self, menu_prices: dict[str, float]):
        self.menu_prices = menu_prices

    def calculate_subtotal(self, items: list[str]) -> float:
        subtotal = 0.0

        for item in items:
            subtotal += self.menu_prices.get(item, 0.0)

        return subtotal


class CodeBasedDiscountStrategy(DiscountStrategy):
    def __init__(self, discount_codes: dict):
        self.discount_codes = discount_codes

    def apply(self, subtotal: float, code: str) -> tuple[float, float]:
        if code not in self.discount_codes:
            return subtotal, 0.0

        discount = self.discount_codes[code]

        if subtotal < discount["minimum"]:
            return subtotal, 0.0

        if discount["type"] == "percent":
            discount_amount = subtotal * discount["value"]
        else:
            discount_amount = discount["value"]

        return subtotal - discount_amount, discount_amount


class ZoneBasedDeliveryFeeCalculator(DeliveryFeeCalculator):
    def __init__(self, zones: list[dict], max_distance: float):
        self.zones = zones
        self.max_distance = max_distance

    def calculate(self, distance: float) -> tuple[float | None, str | None]:
        if distance > self.max_distance:
            return None, f"Delivery distance exceeds maximum of {self.max_distance} km."

        for zone in self.zones:
            if distance <= zone["max_distance"]:
                return zone["fee"], None

        return None, "Could not determine delivery fee."


class PercentageTaxCalculator(TaxCalculator):
    def __init__(self, tax_rate: float):
        self.tax_rate = tax_rate

    def calculate(self, amount: float) -> float:
        return round(amount * self.tax_rate, 2)


class TextInvoiceFormatter(InvoiceFormatter):
    def __init__(self, tax_rate: float):
        self.tax_rate = tax_rate

    def format(
        self, name: str, phone: str, address: str, items: list[str],
        discount_amount: float, discount_code: str,
        delivery_fee: float, tax: float, total: float,
    ) -> str:
        invoice = "=== ORDER ===\n"
        invoice += f"Customer: {name}\n"
        invoice += f"Phone: {phone}\n"
        invoice += f"Address: {address}\n"
        invoice += f"Items: {', '.join(items)}\n"

        if discount_amount > 0:
            invoice += f"Discount ({discount_code}): -${discount_amount:.2f}\n"

        invoice += f"Delivery fee: ${delivery_fee:.2f}\n"
        invoice += f"Tax ({self.tax_rate * 100}%): ${tax:.2f}\n"
        invoice += f"Total: ${total:.2f}\n"
        invoice += "=============\n"

        return invoice


# ──────────────────────────────────────────────
# Orchestrator
# ──────────────────────────────────────────────

class OrderProcessor:
    def __init__(
        self,
        validator: CustomerValidator,
        price_calculator: PriceCalculator,
        discount_strategy: DiscountStrategy,
        delivery_fee_calculator: DeliveryFeeCalculator,
        tax_calculator: TaxCalculator,
        invoice_formatter: InvoiceFormatter,
    ):
        self.validator = validator
        self.price_calculator = price_calculator
        self.discount_strategy = discount_strategy
        self.delivery_fee_calculator = delivery_fee_calculator
        self.tax_calculator = tax_calculator
        self.invoice_formatter = invoice_formatter

    def process(
        self, name: str, phone: str, address: str,
        items: list[str], discount_code: str, delivery_distance: float,
    ) -> str:
        validation_error = self.validator.validate(name, phone, address)
        if validation_error is not None:
            return f"Validation error: {validation_error}"

        subtotal = self.price_calculator.calculate_subtotal(items)
        if subtotal == 0.0:
            return "Order error: no valid items in the order."

        discounted_subtotal, discount_amount = self.discount_strategy.apply(subtotal, discount_code)

        delivery_fee, delivery_error = self.delivery_fee_calculator.calculate(delivery_distance)
        if delivery_error is not None:
            return f"Delivery error: {delivery_error}"

        taxable_amount = discounted_subtotal + delivery_fee
        tax = self.tax_calculator.calculate(taxable_amount)
        total = round(taxable_amount + tax, 2)

        return self.invoice_formatter.format(
            name, phone, address, items,
            discount_amount, discount_code,
            delivery_fee, tax, total,
        )


# ──────────────────────────────────────────────
# Wiring & execution
# ──────────────────────────────────────────────

tax_rate = 0.13

menu_prices = {
    "pizza_s": 8.99,  "pizza_m": 12.99, "pizza_l": 15.99,
    "topping": 1.50,  "drink_s": 1.99,  "drink_l": 2.99,
    "fries":   3.99,  "salad":   5.49,
}

discount_codes = {
    "SAVE10": {"type": "percent", "value": 0.10, "minimum": 20},
    "SAVE20": {"type": "percent", "value": 0.20, "minimum": 40},
    "FLAT5":  {"type": "flat",    "value": 5.00, "minimum": 15},
}

delivery_zones = [
    {"max_distance": 5,  "fee": 2.99},
    {"max_distance": 15, "fee": 5.99},
    {"max_distance": 30, "fee": 8.99},
]

processor = OrderProcessor(
    validator=SimpleCustomerValidator(),
    price_calculator=MenuPriceCalculator(menu_prices),
    discount_strategy=CodeBasedDiscountStrategy(discount_codes),
    delivery_fee_calculator=ZoneBasedDeliveryFeeCalculator(delivery_zones, max_distance=30),
    tax_calculator=PercentageTaxCalculator(tax_rate),
    invoice_formatter=TextInvoiceFormatter(tax_rate),
)

result = processor.process(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
)
print(result)
