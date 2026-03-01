def process_order(name, phone, addr, items, code, dist):
    # check the name
    if name == "" or name is None:
        return "error"

    # check the phone
    if len(phone) < 10:
        return "error"

    # check the address
    if addr == "" or addr is None:
        return "error"

    total = 0

    for i in range(len(items)):
        if items[i] == "pizza_s":
            total += 8.99
        elif items[i] == "pizza_m":
            total += 12.99
        elif items[i] == "pizza_l":
            total += 15.99
        elif items[i] == "topping":
            total += 1.50
        elif items[i] == "drink_s":
            total += 1.99
        elif items[i] == "drink_l":
            total += 2.99
        elif items[i] == "fries":
            total += 3.99
        elif items[i] == "salad":
            total += 5.49
        else:
            total += 0

    if total == 0:
        return "error"

    # apply discount
    disc = 0
    if code == "SAVE10":
        if total >= 20:
            disc = total * 0.10
            total = total - disc
    elif code == "SAVE20":
        if total >= 40:
            disc = total * 0.20
            total = total - disc
    elif code == "FLAT5":
        if total >= 15:
            disc = 5
            total = total - disc

    # delivery
    fee = 0
    if dist <= 5:
        fee = 2.99
    elif dist <= 15:
        fee = 5.99
    elif dist <= 30:
        fee = 8.99
    else:
        return "error"
    total += fee

    # tax
    tax = total * 0.13
    total += tax

    total = round(total, 2)

    # build invoice
    inv = "=== ORDER ===\n"
    inv += f"Customer: {name}\n"
    inv += f"Phone: {phone}\n"
    inv += f"Address: {addr}\n"
    inv += "Items: "
    for i in range(len(items)):
        inv += items[i]
        if i < len(items) - 1:
            inv += ", "
    inv += "\n"
    if disc > 0:
        inv += f"Discount ({code}): -${disc:.2f}\n"
    inv += f"Delivery fee: ${fee:.2f}\n"
    inv += f"Tax (13%): ${tax:.2f}\n"
    inv += f"Total: ${total:.2f}\n"
    inv += "=============\n"

    return inv


result = process_order(
    "John Doe",
    "5141234567",
    "123 Main St",
    ["pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries"],
    "SAVE10",
    8,
)
print(result)
