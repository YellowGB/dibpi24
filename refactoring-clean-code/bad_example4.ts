export {};

function processOrder(name: string, phone: string, addr: string, items: string[], code: string, dist: number): string {
    // check the name
    if (name === "" || name === null) {
        return "error";
    }

    // check the phone
    if (phone.length < 10) {
        return "error";
    }

    // check the address
    if (addr === "" || addr === null) {
        return "error";
    }

    let total = 0;

    for (let i = 0; i < items.length; i++) {
        if (items[i] === "pizza_s") {
            total += 8.99;
        } else if (items[i] === "pizza_m") {
            total += 12.99;
        } else if (items[i] === "pizza_l") {
            total += 15.99;
        } else if (items[i] === "topping") {
            total += 1.50;
        } else if (items[i] === "drink_s") {
            total += 1.99;
        } else if (items[i] === "drink_l") {
            total += 2.99;
        } else if (items[i] === "fries") {
            total += 3.99;
        } else if (items[i] === "salad") {
            total += 5.49;
        } else {
            total += 0;
        }
    }

    if (total === 0) {
        return "error";
    }

    // apply discount
    let disc = 0;
    if (code === "SAVE10") {
        if (total >= 20) {
            disc = total * 0.10;
            total = total - disc;
        }
    } else if (code === "SAVE20") {
        if (total >= 40) {
            disc = total * 0.20;
            total = total - disc;
        }
    } else if (code === "FLAT5") {
        if (total >= 15) {
            disc = 5;
            total = total - disc;
        }
    }

    // delivery
    let fee = 0;
    if (dist <= 5) {
        fee = 2.99;
    } else if (dist <= 15) {
        fee = 5.99;
    } else if (dist <= 30) {
        fee = 8.99;
    } else {
        return "error";
    }
    total += fee;

    // tax
    const tax = total * 0.13;
    total += tax;

    total = Math.round(total * 100) / 100;

    // build invoice
    let inv = "=== ORDER ===\n";
    inv += "Customer: " + name + "\n";
    inv += "Phone: " + phone + "\n";
    inv += "Address: " + addr + "\n";
    inv += "Items: ";
    for (let i = 0; i < items.length; i++) {
        inv += items[i];
        if (i < items.length - 1) {
            inv += ", ";
        }
    }
    inv += "\n";
    if (disc > 0) {
        inv += "Discount (" + code + "): -$" + disc.toFixed(2) + "\n";
    }
    inv += "Delivery fee: $" + fee.toFixed(2) + "\n";
    inv += "Tax (13%): $" + tax.toFixed(2) + "\n";
    inv += "Total: $" + total.toFixed(2) + "\n";
    inv += "=============\n";

    return inv;
}

const result = processOrder(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
);
console.log(result);
