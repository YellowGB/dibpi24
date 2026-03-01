function calc(weight: number, distance: number, zone: number): number {
    let rate = 0;
    if (zone === 1) {
        rate = 5.0;
    } else if (zone === 2) {
        rate = 8.5;
    } else if (zone === 3) {
        rate = 12.0;
    }

    let base = weight * 0.5;
    if (weight > 50) {
        base += (weight - 50) * 0.25;
    }

    const distCost = distance * 0.01 * rate;
    let total = base + distCost;

    if (weight > 100) {
        total *= 1.15;
    }
    if (distance > 1000) {
        total *= 0.95;
    }

    const tax = total * 0.2;
    total += tax;

    return Math.round(total * 100) / 100;
}

console.log(calc(75, 500, 2));
console.log(calc(120, 1500, 1));
console.log(calc(30, 200, 3));
