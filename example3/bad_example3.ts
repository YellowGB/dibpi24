function calc(w: number, d: number, z: number): number {
    let b = 0;
    if (z === 1) {
        b = 5.0;
    } else if (z === 2) {
        b = 8.5;
    } else if (z === 3) {
        b = 12.0;
    }
    let v = w * 0.5;
    if (w > 50) {
        v += (w - 50) * 0.25;
    }
    const k = d * 0.01 * b;
    let m = v + k;
    if (w > 100) {
        m *= 1.15;
    }
    if (d > 1000) {
        m *= 0.95;
    }
    const tx = m * 0.2;
    m += tx;
    return Math.round(m * 100) / 100;
}

console.log(calc(75, 500, 2));
console.log(calc(120, 1500, 1));
console.log(calc(30, 200, 3));
