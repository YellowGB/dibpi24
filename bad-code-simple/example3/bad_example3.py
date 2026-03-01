def calc(weight, distance, zone):
    rate = 0
    if zone == 1:
        rate = 5.0
    elif zone == 2:
        rate = 8.5
    elif zone == 3:
        rate = 12.0

    base = weight * 0.5
    if weight > 50:
        base += (weight - 50) * 0.25

    dist_cost = distance * 0.01 * rate
    total = base + dist_cost

    if weight > 100:
        total *= 1.15
    if distance > 1000:
        total *= 0.95

    tax = total * 0.2
    total += tax

    return round(total, 2)


print(calc(75, 500, 2))
print(calc(120, 1500, 1))
print(calc(30, 200, 3))
